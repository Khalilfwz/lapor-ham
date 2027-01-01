<?php

use App\Http\Middleware\EnforcePortfolioLock;
use App\Http\Middleware\EnsureAdminMfaVerified;
use App\Http\Middleware\EnsureAdminRole;
use App\Http\Middleware\EnsureCitizenOrDemo;
use App\Http\Middleware\InterceptDemoAuth;
use App\Http\Middleware\SecurityHeadersMiddleware;
use App\Http\Middleware\SetLocale;
use App\Services\SecurityLogger;
use App\Support\PortfolioLock;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append([
            SecurityHeadersMiddleware::class,
            EnforcePortfolioLock::class,
        ]);

        $middleware->web(append: [
            SetLocale::class,
        ]);

        $middleware->alias([
            'admin' => EnsureAdminRole::class,
            'admin.mfa' => EnsureAdminMfaVerified::class,
            'demo.auth' => InterceptDemoAuth::class,
            'citizen.auth' => EnsureCitizenOrDemo::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            $retryAfter = (int) ($e->getHeaders()['Retry-After'] ?? 60);

            if (! PortfolioLock::isDemoEnabled()) {
                SecurityLogger::log(
                    'RATE_LIMIT_EXCEEDED',
                    'Batas permintaan terlampaui (HTTP 429) pada rute: /' . ltrim($request->path(), '/'),
                    $request->user()?->id,
                    $request->user()?->email,
                    $request->ip()
                );
            }

            return response()->view('errors.429', [
                'retryAfter' => $retryAfter,
            ], 429, $e->getHeaders());
        });
    })->create();

$app->booted(function () use ($app): void {
    $config = $app['config'];

    TrustProxies::at($config->get('proxy.proxies') ?? []);

    $headers = $config->get('proxy.headers');
    if (is_int($headers)) {
        TrustProxies::withHeaders($headers);
    }
});

return $app;