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
        $realMethod = $request->getRealMethod();
        if ($request->method() !== $realMethod) {
            return false;
        }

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

        $realMethod = $request->getRealMethod();
        if ($request->method() !== $realMethod) {
            return false;
        }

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
}