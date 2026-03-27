<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // ALIAS ROUTE MIDDLEWARE
        $middleware->alias([
            'superadmin' => \App\Http\Middleware\SuperAdminMiddleware::class,
            'is_user'    => \App\Http\Middleware\CheckUserRole::class, // <-- TAMBAHAN GEMBOK KITA
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();