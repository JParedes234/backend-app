<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (ValidationException $e, $request) {
            return response()->json([
                'message' => 'Datos inválidos',
                'errors' => $e->errors(),
            ], 422);
        });

        $exceptions->renderable(function (\Throwable $e, $request) {
            return response()->json([
                'message' => $e->getMessage(),
                'type' => get_class($e),
            ], 500);
        });
    })->create();
