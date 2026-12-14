<?php

use App\Catalogos\Catalogo;
use App\Http\Controllers\Web\CodigoCategoriaController;
use App\Http\Controllers\Web\CodigoProveedorController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CarritoController;
use App\Http\Controllers\Web\CatalogoController;
use App\Http\Controllers\Web\ContrasenaController;
use App\Http\Controllers\Web\CuentaController;
use App\Http\Controllers\Web\EstanteriaController;
use App\Http\Controllers\Web\EtiquetaLibroController;
use App\Http\Controllers\Web\FacturaController;
use App\Http\Controllers\Web\FotoAutorController;
use App\Http\Controllers\Web\FotoClienteController;
use App\Http\Controllers\Web\IsbnNuevoController;
use App\Http\Controllers\Web\LicenciaController;
use App\Http\Controllers\Web\OrdenVentaController;
use App\Http\Controllers\Web\PagoController;
use App\Http\Controllers\Web\PerfilController;
use App\Http\Controllers\Web\PortadaController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\ReposicionController;
use App\Http\Controllers\Web\SeguimientoController;
use App\Http\Controllers\Web\TiendaController;
use App\Http\Middleware\RecordarListado;
use App\Http\Middleware\SoloAdmin;
use App\Http\Middleware\SoloCliente;
use Illuminate\Support\Facades\Route;

// Tienda pública: se puede ver el catálogo sin iniciar sesión.
Route::middleware(RecordarListado::class)->group(function () {
    Route::get('/', [TiendaController::class, 'index'])->name('tienda.index');
    Route::get('/tienda/{libro}', [TiendaController::class, 'show'])->whereNumber('libro')->name('tienda.show');
});

// Solo visitantes sin sesión.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
    Route::get('/registro', [CuentaController::class, 'create'])->name('registro');
    Route::post('/registro', [CuentaController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('registro.store');
    Route::get('/registro/foto', [CuentaController::class, 'fotoRegistro'])->name('registro.foto');
    Route::controller(ContrasenaController::class)->group(function () {
        Route::get('/olvide-contrasena', 'solicitar')->name('password.request');
        Route::post('/olvide-contrasena', 'enviar')->middleware('throttle:3,1')->name('password.email');
        Route::get('/restablecer-contrasena/{token}', 'formulario')->name('password.reset');
        Route::post('/restablecer-contrasena', 'restablecer')->middleware('throttle:6,1')->name('password.update');
    });
});

// Cualquier cuenta con sesión.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/perfil/foto', [CuentaController::class, 'foto'])->name('perfil.foto');

    // Confirmación del correo.
    Route::get('/correo/confirmar', [CuentaController::class, 'aviso'])->name('verification.notice');
    Route::post('/correo/reenviar', [CuentaController::class, 'reenviar'])
        ->middleware('throttle:3,1')
        ->name('verification.send');
});

// Enlace del correo de confirmación: fuera de «auth» para que funcione sin sesión.
Route::get('/correo/confirmar/{id}/{hash}', [CuentaController::class, 'confirmar'])
    ->whereNumber('id')
    ->middleware('throttle:6,1')
    ->name('verification.verify');

// Portadas: públicas, como el catálogo.
Route::get('/portadas/{libro}', PortadaController::class)->whereNumber('libro')->name('portadas.show');

// Carrito y compras: clientes con el correo confirmado.
Route::middleware(['auth', SoloCliente::class, 'verified'])->group(function () {
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::delete('/carrito/{linea}', [CarritoController::class, 'quitar'])->name('carrito.quitar');
    Route::patch('/carrito/{linea}', [CarritoController::class, 'cambiar'])->name('carrito.cambiar');
    Route::post('/carrito/pedido', [CarritoController::class, 'comprar'])->name('carrito.comprar');
    Route::get('/mis-pedidos', [CarritoController::class, 'pedidos'])->name('pedidos.index');
    Route::post('/mis-pedidos/{orden}/cancelar', [CarritoController::class, 'cancelar'])->whereNumber('orden')->middleware('throttle:10,1')->name('pedidos.cancelar');
    Route::get('/pagar/{orden}', [PagoController::class, 'show'])->whereNumber('orden')->name('pago.show');
    Route::post('/pagar/{orden}', [PagoController::class, 'store'])->whereNumber('orden')->middleware('throttle:10,1')->name('pago.store');

    Route::controller(PerfilController::class)->group(function () {
        Route::get('/mi-cuenta', 'edit')->name('perfil.edit');
        Route::put('/mi-cuenta', 'update')->name('perfil.update');
        Route::put('/mi-cuenta/contrasena', 'contrasena')->middleware('throttle:6,1')->name('perfil.contrasena');
    });

    // Estantería: libros digitales, facturas, favoritos y lista de espera propios.
    Route::controller(EstanteriaController::class)->group(function () {
        Route::get('/mi-estanteria', 'index')->name('estanteria.index');
        Route::get('/mi-biblioteca', 'biblioteca')->name('estanteria.biblioteca');
        Route::get('/mi-biblioteca/{licencia}', 'titulo')->whereNumber('licencia')->name('estanteria.titulo');
        Route::get('/mi-estanteria/leer/{licencia}', 'leer')->whereNumber('licencia')->name('estanteria.leer');
        Route::get('/mi-estanteria/archivo/{licencia}', 'archivo')->whereNumber('licencia')->name('estanteria.archivo');
        Route::put('/mi-estanteria/avance/{licencia}', 'avance')->whereNumber('licencia')->name('estanteria.avance');
        Route::get('/mis-facturas/{factura}', 'factura')->whereNumber('factura')->name('estanteria.factura');
        Route::post('/guardados', 'guardar')->name('estanteria.guardar');
        Route::delete('/guardados/{guardado}', 'quitar')->whereNumber('guardado')->name('estanteria.quitar');
    });
});

// Administración: solo el personal.
Route::middleware(['auth', SoloAdmin::class, RecordarListado::class])->group(function () {
    Route::view('/inicio', 'inicio')->name('inicio');

    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/pdf/{tipo}', [ReporteController::class, 'pdf'])->whereIn('tipo', array_keys(ReporteController::PDF))->name('reportes.pdf');
    Route::get('/autores/{autor}/foto', FotoAutorController::class)->whereNumber('autor')->name('autores.foto');
    Route::get('/clientes/{cliente}/foto', FotoClienteController::class)->whereNumber('cliente')->name('clientes.foto');

    Route::get('/libros/isbn-nuevo', IsbnNuevoController::class)->name('libros.isbn-nuevo');
    Route::get('/categorias/codigo-nuevo', CodigoCategoriaController::class)->name('categorias.codigo-nuevo');
    Route::get('/proveedores/codigo-nuevo', CodigoProveedorController::class)->name('proveedores.codigo-nuevo');

    // Catálogos de datos maestros: un controlador común, definido por app/Catalogos.
    foreach (array_keys(Catalogo::TODOS) as $c) {
        Route::controller(CatalogoController::class)->prefix($c)->name("{$c}.")->group(function () use ($c) {
            Route::get('/', 'index')->defaults('catalogo', $c)->name('index');
            Route::get('/create', 'create')->defaults('catalogo', $c)->name('create');
            Route::post('/', 'store')->defaults('catalogo', $c)->name('store');
            Route::get('/{id}', 'show')->whereNumber('id')->defaults('catalogo', $c)->name('show');
            Route::get('/{id}/edit', 'edit')->whereNumber('id')->defaults('catalogo', $c)->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->defaults('catalogo', $c)->name('update');
            Route::delete('/{id}', 'destroy')->whereNumber('id')->defaults('catalogo', $c)->name('destroy');
        });
    }

    Route::delete('/etiquetas/{etiqueta}/libros/{libro}', [EtiquetaLibroController::class, 'destroy'])
        ->whereNumber(['etiqueta', 'libro'])->name('etiquetas.libros.quitar');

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
