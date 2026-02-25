<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\ActiveUserMiddleware;
use App\Http\Middleware\RoleMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
        'role'   => \App\Http\Middleware\RoleMiddleware::class,
        'active' => \App\Http\Middleware\ActiveUserMiddleware::class,
        // 'admin' => \App\Http\Middleware\AdminAuth::class,
         
    ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
