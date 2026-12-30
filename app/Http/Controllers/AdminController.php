<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\SecurityLog;
use App\Services\SecurityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showMfa(Request $request): View|RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        if ($request->session()->get('admin_mfa_verified') === true) {
            return redirect()->route('admin.dashboard', $this->localeParams());
        }

        $expiresAt = $request->session()->get('admin_mfa_expires_at');
        $otpCode = $request->session()->get('admin_mfa_code');

        if (! $otpCode || ! $expiresAt || now()->timestamp > (int) $expiresAt) {
            $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = now()->addMinutes(5)->timestamp;

            $request->session()->put([
                'admin_mfa_code' => $otpCode,
                'admin_mfa_expires_at' => $expiresAt,
            ]);

            SecurityLogger::log(
                'ADMIN_MFA_CHALLENGE',
                'Kode OTP MFA 2-Langkah diterbitkan untuk sesi admin ' . Auth::user()->email . '.',
                Auth::id(),
                Auth::user()->email,
                $request->ip()
            );
        }

        return view('admin.mfa', [
            'otpCode' => $otpCode,
            'expiresAt' => $expiresAt,
        ]);
    }

    public function verifyMfa(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $throttleKey = 'mfa-verify:' . Auth::id() . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $userId = Auth::id();
            $userEmail = Auth::user()?->email ?? 'unknown';

            SecurityLogger::log(
                'ADMIN_MFA_LOCKOUT',
                "Terlalu banyak percobaan OTP MFA gagal (melebihi batas 5x) untuk admin {$userEmail}. Sesi dihentikan.",
                $userId,
                $userEmail,
                $request->ip()
            );

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login', $this->localeParams())
                ->withErrors(['email' => __('admin.errors.mfa_lockout')]);
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $sessionCode = (string) $request->session()->get('admin_mfa_code', '');
        $expiresAt = (int) $request->session()->get('admin_mfa_expires_at', 0);

        if ($sessionCode === '' || now()->timestamp > $expiresAt) {
            return back()->withErrors([
                'otp' => __('admin.errors.mfa_expired'),
            ]);
        }

        if (! hash_equals($sessionCode, (string) $validated['otp'])) {
            RateLimiter::hit($throttleKey, 300);

            SecurityLogger::log(
                'ADMIN_MFA_FAILED',
                'Verifikasi OTP MFA gagal untuk admin ' . Auth::user()->email . '.',
                Auth::id(),
                Auth::user()->email,
                $request->ip()
            );

            return back()->withErrors([
                'otp' => __('admin.errors.mfa_invalid'),
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put('admin_mfa_verified', true);
        $request->session()->forget(['admin_mfa_code', 'admin_mfa_expires_at']);

        SecurityLogger::log(
            'ADMIN_MFA_VERIFIED',
            'Verifikasi MFA Admin berhasil untuk ' . Auth::user()->email . '.',
            Auth::id(),
            Auth::user()->email,
            $request->ip()
        );

        return redirect()
            ->route('admin.dashboard', $this->localeParams())
            ->with('success', __('admin.flash.mfa_verified'));
    }

    public function resendMfa(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(5)->timestamp;

        $request->session()->put([
            'admin_mfa_code' => $otpCode,
            'admin_mfa_expires_at' => $expiresAt,
        ]);

        SecurityLogger::log(
            'ADMIN_MFA_CHALLENGE',
            'Kode OTP MFA baru diterbitkan ulang untuk sesi admin ' . Auth::user()->email . '.',
            Auth::id(),
            Auth::user()->email,
            $request->ip()
        );

        return back()->with('success', __('admin.flash.mfa_resent'));
    }

    public function index(Request $request): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'diproses' => Report::where('status', 'diproses')->count(),
            'selesai' => Report::where('status', 'selesai')->count(),
            'ditolak' => Report::where('status', 'ditolak')->count(),
        ];

        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $query = Report::with('user')->latest();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            if ($search !== '') {
                $query->where(function ($q) use ($search, $likeOperator) {
                    $q->where('ticket_code', $likeOperator, '%' . $search . '%')
                        ->orWhere('title', $likeOperator, '%' . $search . '%')
                        ->orWhere('incident_location', $likeOperator, '%' . $search . '%');
                });
            }
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $reports = $query->get();

        return view('admin.dashboard', compact('reports', 'stats'));
    }

    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $validated = $request->validate([
            'statusSelect' => ['required', 'in:pending,diproses,selesai,ditolak'],
            'followUpNotes' => ['required', 'string'],
        ]);

        $report = Report::findOrFail($id);
        $oldStatus = $report->status;

        $report->update([
            'status' => $validated['statusSelect'],
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'admin_id' => Auth::id(),
            'status' => $validated['statusSelect'],
            'admin_note' => $validated['followUpNotes'],
        ]);

        SecurityLogger::log(
            'REPORT_STATUS_UPDATED',
            "Status laporan #{$report->ticket_code} diubah dari '{$oldStatus}' menjadi '{$validated['statusSelect']}' oleh " . Auth::user()->email . '.',
            Auth::id(),
            Auth::user()->email,
            $request->ip()
        );

        return back()->with('success', __('admin.flash.status_updated', [
            'ticket' => $report->ticket_code,
            'status' => __('admin.statuses.' . $validated['statusSelect']),
        ]));
    }

    public function securityLogs(Request $request): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
        $query = SecurityLog::with('user')->latest('created_at');

        if ($request->filled('event_type') && $request->event_type !== 'all') {
            $query->where('event_type', $request->event_type);
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            if ($search !== '') {
                $query->where(function ($builder) use ($search, $likeOperator) {
                    $builder->where('ip_address', $likeOperator, '%' . $search . '%')
                        ->orWhere('description', $likeOperator, '%' . $search . '%')
                        ->orWhere('event_type', $likeOperator, '%' . $search . '%');
                });
            }
        }

        $logStats = [
            'total' => (clone $query)->reorder()->count(),
            'failed_or_locked' => (clone $query)->reorder()->whereIn('event_type', [
                'LOGIN_FAILED',
                'LOGIN_LOCKOUT',
                'ADMIN_MFA_FAILED',
                'ADMIN_MFA_LOCKOUT',
            ])->count(),
            'blocked_threats' => (clone $query)->reorder()->whereIn('event_type', [
                'UNAUTHORIZED_ACCESS_403',
                'MALICIOUS_UPLOAD_BLOCKED',
                'RATE_LIMIT_EXCEEDED',
            ])->count(),
            'verified_auth' => (clone $query)->reorder()->whereIn('event_type', [
                'ADMIN_MFA_VERIFIED',
                'LOGIN_SUCCESS',
            ])->count(),
        ];

        $logs = $query->paginate(15)->withQueryString();
        $eventTypes = SecurityLog::select('event_type')->distinct()->orderBy('event_type')->pluck('event_type');

        return view('admin.security-logs', compact('logs', 'eventTypes', 'logStats'));
    }

    /**
     * @return array<string, string>
     */
    private function localeParams(): array
    {
        return app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    }
}