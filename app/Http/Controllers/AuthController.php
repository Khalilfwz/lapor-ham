<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SecurityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            $this->recordSecurityEvent(
                'LOGIN_LOCKOUT',
                "Percobaan login melebihi batas (5x) untuk email {$credentials['email']} ({$seconds} detik tersisa).",
                $request,
                null
            );

            return back()
                ->withErrors([
                    'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
                ])
                ->onlyInput('email');
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            $this->recordSecurityEvent(
                'LOGIN_FAILED',
                "Percobaan login gagal untuk email: {$credentials['email']}",
                $request,
                null
            );

            return back()
                ->withErrors([
                    'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
                ])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->forget(['admin_mfa_verified', 'admin_mfa_code', 'mfa_simulation_code']);

        $user = Auth::user();

        $this->recordSecurityEvent(
            'LOGIN_SUCCESS',
            "Pengguna {$user->email} ({$user->role}) berhasil masuk ke portal.",
            $request,
            $user->id
        );

        return redirect()
            ->route('home')
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers(),
            ],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => Str::lower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => 'warga',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        $this->recordSecurityEvent(
            'USER_REGISTERED',
            "Akun warga baru berhasil terdaftar: {$user->email}",
            $request,
            $user->id
        );

        return redirect()
            ->route('home')
            ->with('success', 'Registrasi akun berhasil! Selamat datang di LaporHAM.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            $this->recordSecurityEvent(
                'LOGOUT',
                "Pengguna {$user->email} keluar dari sistem.",
                $request,
                $user->id
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda telah keluar dari sesi LaporHAM.');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $user = User::where('email', Str::lower($validated['email']))->first();

        if ($user) {
            $token = Password::broker()->createToken($user);

            $this->recordSecurityEvent(
                'PASSWORD_RESET_REQUESTED',
                "Permintaan reset kata sandi dibuat untuk email: {$user->email}",
                $request,
                $user->id
            );

            if (app()->environment('local')) {
                $resetUrl = route('password.reset', [
                    'token' => $token,
                    'email' => $user->email,
                ]);
                $request->session()->flash('demo_reset_link', $resetUrl);
            }
        } else {
            $this->recordSecurityEvent(
                'PASSWORD_RESET_REQUESTED',
                "Permintaan reset kata sandi untuk email tidak terdaftar: {$validated['email']}",
                $request,
                null
            );
        }

        return back()->with(
            'status',
            'Jika alamat email tersebut terdaftar di sistem kami, tautan pengaturan ulang kata sandi telah disiapkan.'
        );
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => [
                'required',
                'confirmed',
                PasswordRule::min(8)->mixedCase()->numbers(),
            ],
        ]);

        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) use ($request): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                $this->recordSecurityEvent(
                    'PASSWORD_RESET_SUCCESS',
                    "Kata sandi berhasil diatur ulang untuk akun: {$user->email}",
                    $request,
                    $user->id
                );
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Kata sandi Anda berhasil diperbarui. Silakan masuk dengan kata sandi baru.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Token pengaturan ulang kata sandi tidak valid atau telah kedaluwarsa.']);
    }

    private function recordSecurityEvent(string $eventType, string $description, Request $request, ?int $userId = null): void
    {
        if (!class_exists(SecurityLogger::class) || !method_exists(SecurityLogger::class, 'log')) {
            return;
        }

        $params = (new \ReflectionMethod(SecurityLogger::class, 'log'))->getParameters();
        $args = [];

        foreach ($params as $param) {
            $name = strtolower($param->getName());
            $type = $param->getType() instanceof \ReflectionNamedType ? $param->getType()->getName() : '';

            if ($type === Request::class || str_contains($name, 'request')) {
                $args[] = $request;
            } elseif (str_contains($name, 'event') || str_contains($name, 'type')) {
                $args[] = $eventType;
            } elseif (str_contains($name, 'desc') || str_contains($name, 'message') || str_contains($name, 'detail')) {
                $args[] = $description;
            } elseif (str_contains($name, 'user') || $type === 'int') {
                $args[] = $userId;
            } elseif (str_contains($name, 'ip')) {
                $args[] = $request->ip();
            } elseif ($param->isDefaultValueAvailable()) {
                $args[] = $param->getDefaultValue();
            } else {
                $args[] = null;
            }
        }

        SecurityLogger::log(...$args);
    }
}
