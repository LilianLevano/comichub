<?php

use App\Http\Middleware\PreventReadOnlyWrites;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Trusted proxy addresses live in config/trustedproxy.php (Docker network + Cloudflare).
        // X-Forwarded-Host is not trusted, so a client cannot spoof the host used in generated links.
        $middleware->trustProxies(headers: Request::HEADER_X_FORWARDED_FOR
            | Request::HEADER_X_FORWARDED_PORT
            | Request::HEADER_X_FORWARDED_PROTO
        );

        // Reject requests for any host other than APP_URL (localhost stays allowed for the container health check).
        $middleware->trustHosts(at: ['^localhost$', '^127\.0\.0\.1$']);

        $middleware->web(append: [SecurityHeaders::class, PreventReadOnlyWrites::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
