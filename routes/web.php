<?php

use App\Http\Controllers\Web\AuthController;
use Illuminate\Support\Facades\Route;

// Solo visitantes sin sesión.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

// Área privada: requiere sesión iniciada.
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('inicio'));
    Route::view('/inicio', 'inicio')->name('inicio');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Aquí se agregan las pantallas de cada módulo de B.O.O.K.
});
