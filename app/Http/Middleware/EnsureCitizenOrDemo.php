<?php

namespace App\Http\Middleware;

use App\Http\Controllers\DemoPortfolioController;
use App\Support\DemoSession;
use App\Support\PortfolioLock;
use Closure;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Symfony\Component\HttpFoundation\Response;

class EnsureCitizenOrDemo
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! PortfolioLock::isDemoEnabled()) {
            return app(Authenticate::class)->handle($request, $next);
        }

        if (! DemoSession::isAuthenticated($request)) {
            $wasExpired = DemoSession::isExpired($request);
            DemoSession::clearAuth($request);

            $langQuery = app()->getLocale() === 'en' ? ['lang' => 'en'] : [];
            $redirect = redirect()->route('login', $langQuery);

            return $wasExpired
                ? $redirect->with('warning', __('demo.messages.session_expired'))
                : $redirect->with('status', __('demo.messages.login_required'));
        }

        $controller = app(DemoPortfolioController::class);
        $routeName = $request->route()?->getName();
        $id = (int) ($request->route('id') ?? 0);

        $result = match ($routeName) {
            'reports.index' => $controller->index($request),
            'reports.create' => $controller->create(),
            'reports.store' => $controller->store($request),
            'reports.show' => $controller->show($request, $id),
            'reports.evidence' => $controller->downloadEvidence($request, $id),
            default => abort(404),
        };

        return Router::toResponse($request, $result);
    }
}