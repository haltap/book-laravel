<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\FacturaController;
use App\Http\Controllers\Web\LicenciaController;
use App\Http\Controllers\Web\OrdenVentaController;
use App\Http\Controllers\Web\ReposicionController;
use App\Http\Controllers\Web\SeguimientoController;
use App\Http\Middleware\RecordarListado;
use Illuminate\Support\Facades\Route;

// Solo visitantes sin sesión.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

// Área privada: requiere sesión iniciada.
Route::middleware(['auth', RecordarListado::class])->group(function () {
    Route::get('/', fn () => redirect()->route('inicio'));
    Route::view('/inicio', 'inicio')->name('inicio');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Módulo 1: órdenes de venta.
    Route::resource('ordenes', OrdenVentaController::class)
        ->parameters(['ordenes' => 'orden'])
        ->whereNumber('orden');
    Route::patch('/ordenes/{orden}/estado', [OrdenVentaController::class, 'cambiarEstado'])
        ->whereNumber('orden')
        ->name('ordenes.estado');

    // Módulo 2: facturación.
    Route::resource('facturas', FacturaController::class)
        ->parameters(['facturas' => 'factura'])
        ->whereNumber('factura');
    Route::post('/facturas/{factura}/pagar', [FacturaController::class, 'pagar'])
        ->whereNumber('factura')
        ->name('facturas.pagar');
    Route::post('/facturas/{factura}/anular', [FacturaController::class, 'anular'])
        ->whereNumber('factura')
        ->name('facturas.anular');

    // Módulo 3: reposición de inventario.
    Route::resource('reposiciones', ReposicionController::class)
        ->parameters(['reposiciones' => 'reposicion'])
        ->whereNumber('reposicion');
    Route::post('/reposiciones/{reposicion}/confirmar', [ReposicionController::class, 'confirmar'])
        ->whereNumber('reposicion')
        ->name('reposiciones.confirmar');
    Route::post('/reposiciones/{reposicion}/anular', [ReposicionController::class, 'anular'])
        ->whereNumber('reposicion')
        ->name('reposiciones.anular');

    // Módulo 4: licencias de lectura y lector virtual.
    Route::resource('licencias', LicenciaController::class)
        ->parameters(['licencias' => 'licencia'])
        ->whereNumber('licencia');
    Route::get('/licencias/{licencia}/leer', [LicenciaController::class, 'leer'])
        ->whereNumber('licencia')
        ->name('licencias.leer');
    Route::get('/licencias/{licencia}/archivo', [LicenciaController::class, 'archivo'])
        ->whereNumber('licencia')
        ->name('licencias.archivo');
    Route::post('/licencias/{licencia}/revocar', [LicenciaController::class, 'revocar'])
        ->whereNumber('licencia')
        ->name('licencias.revocar');
    Route::post('/licencias/{licencia}/reactivar', [LicenciaController::class, 'reactivar'])
        ->whereNumber('licencia')
        ->name('licencias.reactivar');

    // Módulo 5: favoritos y lista de espera.
    Route::resource('seguimientos', SeguimientoController::class)
        ->parameters(['seguimientos' => 'seguimiento'])
        ->whereNumber('seguimiento');
    Route::post('/seguimientos/{seguimiento}/avisar', [SeguimientoController::class, 'avisar'])
        ->whereNumber('seguimiento')
        ->name('seguimientos.avisar');
});
