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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\CheckInstallation::class);
        
        // Register role-based access control middleware
        // Usage in routes: Route::middleware(['auth', 'admin'])->group(...)
        // or: Route::middleware(['auth', 'customer'])->group(...)
        $middleware->alias([
            'customer' => \App\Http\Middleware\EnsureUserIsCustomer::class,
            'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
