<?php

use App\Catalogos\Catalogo;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\FacturaController;
use App\Http\Controllers\Api\LicenciaController;
use App\Http\Controllers\Api\OrdenVentaController;
use App\Http\Controllers\Api\ReposicionController;
use App\Http\Controllers\Api\SeguimientoController;
use App\Http\Middleware\SoloAdmin;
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

    // Módulos de administración: solo personal.
    Route::middleware(SoloAdmin::class)->group(function () {
        // Catálogos de datos maestros.
        foreach (array_keys(Catalogo::TODOS) as $c) {
            Route::get("/{$c}", [CatalogoController::class, 'index'])->defaults('catalogo', $c)->name("api.{$c}.index");
            Route::post("/{$c}", [CatalogoController::class, 'store'])->defaults('catalogo', $c)->name("api.{$c}.store");
            Route::get("/{$c}/{id}", [CatalogoController::class, 'show'])->whereNumber('id')->defaults('catalogo', $c)->name("api.{$c}.show");
            Route::match(['put', 'patch'], "/{$c}/{id}", [CatalogoController::class, 'update'])->whereNumber('id')->defaults('catalogo', $c)->name("api.{$c}.update");
            Route::delete("/{$c}/{id}", [CatalogoController::class, 'destroy'])->whereNumber('id')->defaults('catalogo', $c)->name("api.{$c}.destroy");
        }

        // Módulo 1: órdenes de venta.
        Route::apiResource('ordenes', OrdenVentaController::class)
            ->parameters(['ordenes' => 'orden'])
            ->whereNumber('orden')
            ->names('api.ordenes');
        Route::patch('/ordenes/{orden}/estado', [OrdenVentaController::class, 'cambiarEstado'])
            ->whereNumber('orden')
            ->name('api.ordenes.estado');

        // Módulo 2: facturación.
        Route::apiResource('facturas', FacturaController::class)
            ->parameters(['facturas' => 'factura'])
            ->whereNumber('factura')
            ->names('api.facturas');
        Route::post('/facturas/{factura}/pagar', [FacturaController::class, 'pagar'])
            ->whereNumber('factura')
            ->name('api.facturas.pagar');
        Route::post('/facturas/{factura}/anular', [FacturaController::class, 'anular'])
            ->whereNumber('factura')
            ->name('api.facturas.anular');

        // Módulo 3: reposición de inventario.
        Route::apiResource('reposiciones', ReposicionController::class)
            ->parameters(['reposiciones' => 'reposicion'])
            ->whereNumber('reposicion')
            ->names('api.reposiciones');
        Route::post('/reposiciones/{reposicion}/confirmar', [ReposicionController::class, 'confirmar'])
            ->whereNumber('reposicion')
            ->name('api.reposiciones.confirmar');
        Route::post('/reposiciones/{reposicion}/anular', [ReposicionController::class, 'anular'])
            ->whereNumber('reposicion')
            ->name('api.reposiciones.anular');

        // Módulo 4: licencias de lectura y lector virtual.
        Route::apiResource('licencias', LicenciaController::class)
            ->parameters(['licencias' => 'licencia'])
            ->whereNumber('licencia')
            ->names('api.licencias');
        Route::post('/licencias/{licencia}/revocar', [LicenciaController::class, 'revocar'])
            ->whereNumber('licencia')
            ->name('api.licencias.revocar');
        Route::post('/licencias/{licencia}/reactivar', [LicenciaController::class, 'reactivar'])
            ->whereNumber('licencia')
            ->name('api.licencias.reactivar');
        Route::post('/licencias/{licencia}/acceso', [LicenciaController::class, 'acceso'])
            ->whereNumber('licencia')
            ->name('api.licencias.acceso');

        // Módulo 5: favoritos y lista de espera.
        Route::apiResource('seguimientos', SeguimientoController::class)
            ->parameters(['seguimientos' => 'seguimiento'])
            ->whereNumber('seguimiento')
            ->names('api.seguimientos');
        Route::post('/seguimientos/{seguimiento}/avisar', [SeguimientoController::class, 'avisar'])
            ->whereNumber('seguimiento')
            ->name('api.seguimientos.avisar');
    });
});
