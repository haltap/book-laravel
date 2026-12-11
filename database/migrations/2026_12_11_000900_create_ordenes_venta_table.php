<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 1: Órdenes de venta.
 * Un cliente tiene 0..N órdenes; cada orden exige 1 cliente y tiene 1..N líneas de detalle.
 * montoTotal lo recalcula OrdenVentaService a partir del detalle.
 * direccionEnvio es la dirección usada en ESTA orden (histórica).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenesVenta', function (Blueprint $table) {
            $table->id('ordenVentaId');
            $table->string('numeroOrden', 20)->unique();
            $table->foreignId('clienteId')->index()
                ->constrained('clientes', 'clienteId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaOrden')->index();
            $table->string('direccionEnvio', 255)->nullable();
            $table->decimal('montoTotal', 10, 2)->default(0);
            $table->foreignId('estadoOrdenId')
                ->constrained('estadosOrden', 'estadoOrdenId')
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');

            $table->index(['estadoOrdenId', 'fechaOrden']);
        });

        RestriccionSql::check('ordenesVenta', 'ckOrdenesVentaMontoTotal', 'montoTotal >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenesVenta');
    }
};
