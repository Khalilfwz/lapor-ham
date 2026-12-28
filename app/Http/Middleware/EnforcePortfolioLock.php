<?php

namespace App\Http\Middleware;

use App\Support\PortfolioLock;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePortfolioLock
{
    public function handle(Request $request, Closure $next): Response
    {
        if (PortfolioLock::isEnabled() && ! PortfolioLock::isAllowedRequest($request)) {
            abort(404);
        }

        return $next($request);
    }
}