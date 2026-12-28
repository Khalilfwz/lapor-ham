<?php

namespace App\Http\Middleware;

use App\Support\PortfolioLock;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $isLocked = PortfolioLock::isEnabled();

        $connectSrc = $isLocked
            ? "connect-src 'self'"
            : "connect-src 'self' https://nominatim.openstreetmap.org";

        $permissionsPolicy = $isLocked
            ? 'camera=(), microphone=(), geolocation=()'
            : 'camera=(), microphone=(), geolocation=(self)';

        $cspDirectives = [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self'",
            "font-src 'self' data:",
            "img-src 'self' data: blob:",
            $connectSrc,
            "object-src 'none'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ];

        if (app()->isProduction()) {
            $cspDirectives[] = 'upgrade-insecure-requests';
        }

        $csp = implode('; ', $cspDirectives);

        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', $permissionsPolicy);
        $response->headers->set('Content-Security-Policy', $csp);

        if ($isLocked) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        if (app()->isProduction() && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }
}