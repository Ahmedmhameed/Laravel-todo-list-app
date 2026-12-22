<?php

use App\Http\Middleware\AskForCurrentPassword;
use App\Http\Middleware\KeepIntendedUrlInside;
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
        // G31: the routes that change how an account is protected ask for the password.
        $middleware->web(append: [KeepIntendedUrlInside::class, AskForCurrentPassword::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
