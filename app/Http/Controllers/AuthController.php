<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\SecurityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    private const MAX_LOGIN_ATTEMPTS = 5;
    private const BASE_DECAY_SECONDS = 60;
    private const MAX_BACKOFF_EXPONENT = 5;
    private const STRIKES_TTL_HOURS = 2;

    public function showLogin(): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = $this->loginThrottleKey($credentials['email'], (string) $request->ip());
        $strikesKey = $throttleKey . ':strikes';

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_LOGIN_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $strikes = (int) Cache::get($strikesKey, 1);
            $waitLabel = $this->formatLockoutDuration($seconds);

            $this->recordSecurityEvent(
                'LOGIN_LOCKOUT',
                "Percobaan login diblokir (lockout ke-{$strikes}) untuk email {$credentials['email']} ({$seconds} detik tersisa).",
                $request,
                null
            );

            return back()
                ->withErrors([
                    'email' => __('auth_pages.messages.login_throttled', ['wait' => $waitLabel]),
                ])
                ->onlyInput('email');
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            $attempts = RateLimiter::hit($throttleKey, self::BASE_DECAY_SECONDS);

            $this->recordSecurityEvent(
                'LOGIN_FAILED',
                "Percobaan login gagal (percobaan ke-{$attempts}/" . self::MAX_LOGIN_ATTEMPTS . ") untuk email: {$credentials['email']}",
                $request,
                null
            );

            if ($attempts >= self::MAX_LOGIN_ATTEMPTS) {
                $strikes = (int) Cache::get($strikesKey, 0);
                $decaySeconds = self::BASE_DECAY_SECONDS * (2 ** min($strikes, self::MAX_BACKOFF_EXPONENT));
                $nextStrikes = $strikes + 1;

                Cache::put($strikesKey, $nextStrikes, now()->addHours(self::STRIKES_TTL_HOURS));

                RateLimiter::clear($throttleKey);
                for ($i = 0; $i < self::MAX_LOGIN_ATTEMPTS; $i++) {
                    RateLimiter::hit($throttleKey, $decaySeconds);
                }

                $remainingSeconds = RateLimiter::availableIn($throttleKey);
                $waitLabel = $this->formatLockoutDuration($remainingSeconds);

                $this->recordSecurityEvent(
                    'LOGIN_LOCKOUT',
                    "Lockout ke-{$nextStrikes} dipicu untuk email {$credentials['email']} dengan durasi exponential backoff {$decaySeconds} detik ({$remainingSeconds} detik tersisa).",
                    $request,
                    null
                );

                return back()
                    ->withErrors([
                        'email' => __('auth_pages.messages.login_locked', ['wait' => $waitLabel]),
                    ])
                    ->onlyInput('email');
            }

            return back()
                ->withErrors([
                    'email' => __('auth_pages.messages.invalid_credentials'),
                ])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        Cache::forget($strikesKey);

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
            ->with('success', __('auth_pages.messages.login_success', ['name' => $user->name]));
    }

    public function showRegister(): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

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
            ->with('success', __('auth_pages.messages.register_success'));
    }

    public function logout(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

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
            ->with('success', __('auth_pages.messages.logout_success'));
    }

    public function showForgotPassword(): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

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
             __('auth_pages.messages.reset_link_sent')
        );
    }

    public function showResetPassword(Request $request, string $token): View
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        abort_if(\App\Support\PortfolioLock::isEnabled(), 404);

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
                ->with('status', __('auth_pages.messages.password_reset_success'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => __('auth_pages.messages.reset_token_invalid')]);
    }

    private function loginThrottleKey(string $email, string $ip): string
    {
        return Str::transliterate(Str::lower($email) . '|' . $ip);
    }

    private function formatLockoutDuration(int $seconds): string
    {
        $seconds = max(1, $seconds);

        if ($seconds < 60) {
            return __('auth_pages.messages.duration_seconds', ['seconds' => $seconds]);
        }

        $minutes = intdiv($seconds, 60);
        $remainingSeconds = $seconds % 60;

        return $remainingSeconds > 0
        ? __('auth_pages.messages.duration_minutes_seconds', [
                'minutes' => $minutes,
                'rem' => $remainingSeconds,
                'seconds' => $seconds,
            ])
            : __('auth_pages.messages.duration_minutes', [
                'minutes' => $minutes,
                'seconds' => $seconds,
            ]);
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