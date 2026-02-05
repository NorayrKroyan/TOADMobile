<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',     // ✅ ADD THIS
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // For mobile Bearer tokens (auth:sanctum), you don't need SPA stateful middleware.
        // Keep empty unless you want to customize middleware groups.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
