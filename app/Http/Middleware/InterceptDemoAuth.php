<?php

namespace App\Http\Middleware;

use App\Http\Controllers\DemoPortfolioController;
use App\Support\PortfolioLock;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class InterceptDemoAuth
{
    private const LOGIN_MAX_ATTEMPTS = 10;

    private const LOGOUT_MAX_ATTEMPTS = 20;

    private const DECAY_SECONDS = 60;

    public function handle(Request $request, Closure $next): Response
    {
        if (! PortfolioLock::isDemoEnabled()) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();

        if ($routeName === 'login.post') {
            $throttled = $this->enforceRateLimit($request, 'login.post', self::LOGIN_MAX_ATTEMPTS, true);
            if ($throttled !== null) {
                return $throttled;
            }
        } elseif ($routeName === 'logout') {
            $throttled = $this->enforceRateLimit($request, 'logout', self::LOGOUT_MAX_ATTEMPTS, false);
            if ($throttled !== null) {
                return $throttled;
            }
        }

        $controller = app(DemoPortfolioController::class);

        $result = match ($routeName) {
            'login' => $controller->showLogin($request),
            'login.post' => $controller->login($request),
            'logout' => $controller->logout($request),
            default => abort(404),
        };

        return Router::toResponse($request, $result);
    }

    private function enforceRateLimit(Request $request, string $action, int $maxAttempts, bool $renderLoginView): ?Response
    {
        $key = 'portfolio-demo:' . $action . ':' . sha1((string) ($request->ip() ?? 'unknown'));

        if (! RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            RateLimiter::hit($key, self::DECAY_SECONDS);

            return null;
        }

        $retryAfter = max(1, RateLimiter::availableIn($key));
        $message = app()->getLocale() === 'en'
            ? "Too many requests. Please try again in {$retryAfter} seconds."
            : "Terlalu banyak permintaan. Silakan coba lagi dalam {$retryAfter} detik.";

        $headers = ['Retry-After' => (string) $retryAfter];

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 429, $headers);
        }

        if ($renderLoginView) {
            if ($request->hasSession()) {
                $request->session()->now('error', $message);
            }

            return response()
                ->view('demo.login', [], 429)
                ->withHeaders($headers);
        }

        $headers['Content-Type'] = 'text/plain; charset=UTF-8';

        return response($message, 429, $headers);
    }
}
