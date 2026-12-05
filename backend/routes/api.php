<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ImpostoController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CheckFrontendToken;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\UseDemoSandbox;

Route::middleware([CheckFrontendToken::class, UseDemoSandbox::class])->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/login/visitante', [AuthController::class, 'loginVisitante'])->middleware('throttle:5,1');
    Route::get('/impostos', [ImpostoController::class, 'index']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/impostos', [ImpostoController::class, 'store']);
        Route::put('/impostos/{id}', [ImpostoController::class, 'update']);
        Route::delete('/impostos/{id}', [ImpostoController::class, 'destroy']);

        Route::middleware(EnsureAdmin::class)->group(function () {
            Route::get('/usuarios', [UsuarioController::class, 'index']);
            Route::post('/usuarios', [UsuarioController::class, 'store']);
            Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
            Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
        });
    });
});
