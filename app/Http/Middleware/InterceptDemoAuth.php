<?php

namespace App\Http\Middleware;

use App\Http\Controllers\DemoPortfolioController;
use App\Support\PortfolioLock;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Symfony\Component\HttpFoundation\Response;

class InterceptDemoAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! PortfolioLock::isDemoEnabled()) {
            return $next($request);
        }

        $controller = app(DemoPortfolioController::class);
        $routeName = $request->route()?->getName();

        $result = match ($routeName) {
            'login' => $controller->showLogin($request),
            'login.post' => $controller->login($request),
            'logout' => $controller->logout($request),
            default => abort(404),
        };

        return Router::toResponse($request, $result);
    }
}