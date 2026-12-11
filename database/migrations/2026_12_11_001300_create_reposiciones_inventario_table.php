<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 3: Reposición de inventario (entradas de ejemplares físicos).
 * Un proveedor tiene 0..N entradas y un libro 0..N entradas; cada entrada exige
 * 1 proveedor y 1 libro. Al CONFIRMAR suma existencias; costoTotal lo calcula MySQL.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reposicionesInventario', function (Blueprint $table) {
            $table->id('reposicionInventarioId');
            $table->string('numeroEntrada', 20)->unique();
            $table->foreignId('proveedorId')
                ->constrained('proveedores', 'proveedorId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('libroId')->index()
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedInteger('cantidadRecibida');
            $table->decimal('costoUnitario', 10, 2);
            $table->decimal('costoTotal', 10, 2)->storedAs('cantidadRecibida * costoUnitario');
            $table->string('numeroDocumentoProveedor', 40)->comment('Factura o remisión del proveedor');
            $table->dateTime('fechaRecepcion')->index();
            $table->foreignId('estadoReposicionId')
                ->constrained('estadosReposicion', 'estadoReposicionId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaConfirmacion')->nullable();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');

            $table->unique(['proveedorId', 'numeroDocumentoProveedor', 'libroId'], 'uqReposicionesDocumentoLibro');
            $table->index(['estadoReposicionId', 'fechaRecepcion']);
        });

        RestriccionSql::check('reposicionesInventario', 'ckReposicionesCantidad', 'cantidadRecibida > 0');
        RestriccionSql::check('reposicionesInventario', 'ckReposicionesCosto', 'costoUnitario >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('reposicionesInventario');
    }
};
