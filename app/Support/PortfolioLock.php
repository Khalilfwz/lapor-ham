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

    public static function isAllowedRequest(Request $request): bool
    {
        $allowedMethods = ['GET', 'HEAD'];
        $allowedPaths = config('portfolio.allowed_paths', ['/']);

        if (! in_array($request->getRealMethod(), $allowedMethods, true)) {
            return false;
        }

        if (! is_array($allowedPaths)) {
            return false;
        }

        return in_array($request->getPathInfo(), $allowedPaths, true);
    }
}