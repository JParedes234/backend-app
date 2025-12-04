<?php

use App\Helpers\ApiResponse;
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
        // $exceptions->renderable(function (ValidationException $e, $request) {
        //     $errors = $e->errors();
            
        //     $firstField = array_key_first($errors);
        //     $firstMessage = $errors[$firstField][0];

        //     $message = "Faltan campos obligatorios. El campo '{$firstField}' es obligatorio.";

        //     return ApiResponse::error($message, 400);
        // });
        // $exceptions->renderable(function (ValidationException $e, $request) {
        //     return response()->json([
        //         'message' => 'Datos inválidos',
        //         'errors' => $e->errors(),
        //     ], 422);
        // });

        // $exceptions->renderable(function (\Throwable $e, $request) {
        //     return response()->json([
        //         'message' => $e->getMessage(),
        //         'type' => get_class($e),
        //     ], 500);
        // });
    })->create();
