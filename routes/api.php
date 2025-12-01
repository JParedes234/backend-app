<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('cliente')->group(function () {
        Route::post('/', [ClienteController::class, 'register']);
        Route::get('/login', [ClienteController::class, 'login']);
    });
});
