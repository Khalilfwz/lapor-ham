<?php

namespace App\Support;

use Illuminate\Http\Request;

class PortfolioLock
{
    public static function isEnabled(): bool
    {
        $locked = config('portfolio.locked');

        return is_bool($locked) ? $locked : app()->isProduction();
    }

    public static function isDemoEnabled(): bool
    {
        if (! self::isEnabled()) {
            return false;
        }

        $demo = config('portfolio.demo');

        return is_bool($demo) ? $demo : false;
    }

    public static function isAllowedRequest(Request $request): bool
    {
        if (self::hasMethodSpoofing($request)) {
            return false;
        }

        $realMethod = $request->getRealMethod();
        $allowedPaths = config('portfolio.allowed_paths', ['/']);
        if (
            in_array($realMethod, ['GET', 'HEAD'], true)
            && is_array($allowedPaths)
            && in_array($request->getPathInfo(), $allowedPaths, true)
        ) {
            return true;
        }

        return self::isDemoAllowedRequest($request);
    }

    public static function isDemoAllowedRequest(Request $request): bool
    {
        if (! self::isDemoEnabled()) {
            return false;
        }

        if (self::hasMethodSpoofing($request)) {
            return false;
        }

        $realMethod = $request->getRealMethod();
        $demoRoutes = config('portfolio.demo_routes');
        if (! is_array($demoRoutes)) {
            return false;
        }

        $patterns = $demoRoutes[$realMethod] ?? null;
        if (! is_array($patterns)) {
            return false;
        }

        $path = $request->getPathInfo();
        foreach ($patterns as $pattern) {
            if (is_string($pattern) && $pattern !== '' && preg_match($pattern, $path) === 1) {
                return true;
            }
        }

        return false;
    }

    private static function hasMethodSpoofing(Request $request): bool
    {
        return $request->method() !== $request->getRealMethod()
            || $request->headers->has('X-HTTP-Method-Override')
            || $request->request->has('_method')
            || $request->query->has('_method');
    }
}