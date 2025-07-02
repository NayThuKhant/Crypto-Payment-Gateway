<?php

use App\Exceptions\AppUnauthenticatedException;
use App\Helpers\Responder;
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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        if (request()->wantsJson()) {
            $exceptions->render(function (Exception $e) {
                return match (true) {
                    $e instanceof AppUnauthenticatedException => Responder::unauthenticated($e->getMessage()),
                    default => Responder::internalServerError(),
                };
            });
        }
    })->create();
