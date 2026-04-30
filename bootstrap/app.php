<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))



    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {



        // Aliases – these MUST be here
        $middleware->alias([
            'set.tenant' => \App\Http\Middleware\SetRestaurantContext::class,
            'restaurant.access' => \App\Http\Middleware\EnsureRestaurantAccess::class,
            'role'              => \App\Http\Middleware\CheckRole::class,
            'guest.auth'        => \App\Http\Middleware\GuestSessionAuth::class,
        ]);


        // Priority
        $middleware->priority([

            \Illuminate\Auth\Middleware\Authenticate::class,
            \App\Http\Middleware\GuestSessionAuth::class,
            \App\Http\Middleware\EnsureRestaurantAccess::class,
            \App\Http\Middleware\CheckRole::class,
            \App\Http\Middleware\LockTenantContext::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
