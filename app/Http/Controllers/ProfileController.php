<?php

namespace App\Http\Controllers;

use App\Services\SecurityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);
        
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);
    
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:32'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('profile.edit', $this->localeRouteParams())
            ->with('success', __('profile.messages.updated'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);
    
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        SecurityLogger::log(
            'PASSWORD_RESET',
            "Pengguna {$user->email} memperbarui kata sandi akun dari halaman profil.",
            $user->id,
            $user->email,
            $request->ip()
        );

        return redirect()
            ->route('profile.edit', $this->localeRouteParams())
            ->with('success', __('profile.messages.password_updated'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $request->validateWithBag('userDeletion', [
            'current_password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $userId = $user->id;
        $userEmail = $user->email;

        // Bersihkan berkas bukti privat & laporan milik user jika tidak cascade
        if (method_exists($user, 'reports')) {
            foreach ($user->reports as $report) {
                if (! empty($report->evidence_path)) {
                    Storage::disk('local')->delete($report->evidence_path);
                }
                $report->delete();
            }
        }

        // Kirim null untuk $userId agar tidak bentrok dengan FK saat row user dihapus
        SecurityLogger::log(
            'ACCOUNT_DELETED',
            "Akun pengguna {$user->name} ({$userEmail}, ID: {$userId}) dihapus secara permanen oleh pemilik akun.",
            null,
            $userEmail,
            $request->ip()
        );

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home', $this->localeRouteParams())
            ->with('success', __('profile.messages.deleted'));
    }

    private function localeRouteParams(): array
    {
        return app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
    }
}