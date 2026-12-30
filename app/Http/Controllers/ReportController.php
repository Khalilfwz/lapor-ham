<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportHistory;
use App\Services\SecurityLogger;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ReportController extends Controller
{
    use AuthorizesRequests;

    public function index(): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        if (auth()->user()->role === 'admin') {
            abort(403, __('reports.errors.admin_index_forbidden'));
        }

        $reports = Report::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function create(): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        if (Auth::user()?->role === 'admin') {
            abort(403, __('reports.errors.admin_create_forbidden'));
        }

        return view('reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        if (Auth::user()?->role === 'admin') {
            abort(403, __('reports.errors.admin_create_forbidden'));
        }

        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'max:32'],
            'phone' => ['required', 'string', 'max:32'],
            'caseTitle' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'eventDate' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'chronology' => ['required', 'string', 'max:3000'],
            'evidence' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        if ($validator->fails()) {
            if ($validator->errors()->has('evidence') && $request->hasFile('evidence')) {
                $badFile = $request->file('evidence');
                SecurityLogger::log(
                    'MALICIOUS_UPLOAD_BLOCKED',
                    'Unggahan berkas ditolak: ' . $badFile->getClientOriginalName() . ' (MIME: ' . ($badFile->getMimeType() ?? 'unknown') . ').',
                    Auth::id(),
                    Auth::user()?->email,
                    $request->ip()
                );
            }

            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();
        $evidencePath = null;

        if ($request->hasFile('evidence')) {
            $file = $request->file('evidence');
            $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $safeFilename = Str::uuid()->toString() . '.' . $extension;
            $evidencePath = Storage::disk('local')->putFileAs('private/evidence', $file, $safeFilename);
        }

        $maxAttempts = 5;
        $report = null;

        try {
            for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
                $ticketCode = $this->generateTicketCode();

                try {
                    $report = DB::transaction(static function () use ($validated, $ticketCode, $evidencePath): Report {
                        $createdReport = Report::create([
                            'user_id' => Auth::id(),
                            'ticket_code' => $ticketCode,
                            'reporter_nik' => $validated['nik'],
                            'reporter_phone' => $validated['phone'],
                            'title' => $validated['caseTitle'],
                            'category' => $validated['category'],
                            'incident_date' => $validated['eventDate'],
                            'incident_location' => $validated['location'],
                            'description' => $validated['chronology'],
                            'evidence_path' => $evidencePath,
                            'status' => 'pending',
                        ]);

                        ReportHistory::create([
                            'report_id' => $createdReport->id,
                            'admin_id' => null,
                            'status' => 'pending',
                            'admin_note' => 'Laporan diterima sistem.',
                        ]);

                        return $createdReport;
                    });

                    break;
                } catch (QueryException $e) {
                    if (! $this->isTicketCodeUniqueViolation($e) || $attempt === $maxAttempts) {
                        throw $e;
                    }
                }
            }
        } catch (Throwable $e) {
            if ($evidencePath) {
                Storage::disk('local')->delete($evidencePath);
            }

            throw $e;
        }

        $routeParams = ['id' => $report->id];
        if (app()->getLocale() === 'en') {
            $routeParams['lang'] = 'en';
        }

        return redirect()
            ->route('reports.show', $routeParams)
            ->with('success', __('reports.messages.created', ['ticket' => $report->ticket_code]));
    }

    public function show(Request $request, int $id): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $report = Report::with(['user', 'histories.admin'])->findOrFail($id);

        if ($request->user()->cannot('view', $report)) {
            SecurityLogger::log(
                'UNAUTHORIZED_ACCESS_403',
                "Percobaan akses IDOR ke detail laporan #{$report->ticket_code} (ID: {$report->id}).",
                $request->user()->id,
                $request->user()->email,
                $request->ip()
            );
        }

        $this->authorize('view', $report);

        return view('reports.show', compact('report'));
    }

    public function downloadEvidence(Request $request, int $id): StreamedResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $report = Report::findOrFail($id);

        if ($request->user()->cannot('downloadEvidence', $report)) {
            SecurityLogger::log(
                'UNAUTHORIZED_ACCESS_403',
                "Percobaan unduh tidak sah bukti laporan #{$report->ticket_code} (ID: {$report->id}).",
                $request->user()->id,
                $request->user()->email,
                $request->ip()
            );
        }

        $this->authorize('downloadEvidence', $report);

        if (! $report->evidence_path || ! Storage::disk('local')->exists($report->evidence_path)) {
            abort(404, __('reports.errors.evidence_not_found'));
        }

        if (! Str::startsWith($report->evidence_path, 'private/evidence/')) {
            abort(403, __('reports.errors.evidence_invalid_path'));
        }

        return Storage::disk('local')->download($report->evidence_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, private',
        ]);
    }

    private function generateTicketCode(): string
    {
        $alphabet = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $maxIndex = strlen($alphabet) - 1;
        $suffix = '';

        for ($i = 0; $i < 8; $i++) {
            $suffix .= $alphabet[random_int(0, $maxIndex)];
        }

        return 'LHM-' . now()->year . '-' . $suffix;
    }

    private function isTicketCodeUniqueViolation(QueryException $e): bool
    {
        $sqlState = (string) ($e->errorInfo[0] ?? $e->getCode());
        $driverCode = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : null;
        $message = strtolower($e->getMessage());

        if (! str_contains($message, 'ticket_code')) {
            return false;
        }

        if ($sqlState === '23505') {
            return true;
        }

        if ($sqlState === '23000') {
            return $driverCode === 1062
                || str_contains($message, 'unique constraint')
                || str_contains($message, 'duplicate entry')
                || str_contains($message, 'duplicate key');
        }

        return false;
    }
}