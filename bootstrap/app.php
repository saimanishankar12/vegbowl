<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\NoCache;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Add this section
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class, 
            'password-reset-flow' => \App\Http\Middleware\PasswordResetFlow::class,
            'password-reset-flow-user' => \App\Http\Middleware\PasswordResetUser::class,
             'nocache' => NoCache::class, // ✅ ADD HERE
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
    


