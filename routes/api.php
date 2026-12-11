<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

// Laravel agrega el prefijo /api a todas las rutas de este archivo.

// Público y limitado: 6 intentos de inicio de sesión por minuto.
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('api.login');

// Protegido: requiere token Bearer válido de Sanctum; 60 solicitudes por minuto.
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    // Aquí se agregan las rutas API de cada módulo de B.O.O.K.
});
