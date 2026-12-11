<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Intentos de pago con tarjeta de prueba. No se guarda el número de tarjeta:
 * solo la marca y los últimos cuatro dígitos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagosSimulados', function (Blueprint $table) {
            $table->id('pagoSimuladoId');
            $table->foreignId('ordenVentaId')->index()
                ->constrained('ordenesVenta', 'ordenVentaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('facturaId')->nullable()
                ->constrained('facturas', 'facturaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->string('marca', 20);
            $table->char('ultimosCuatro', 4);
            $table->decimal('monto', 12, 2);
            $table->string('resultado', 12)->index(); // APROBADO | RECHAZADO
            $table->string('motivo', 120)->nullable();
            $table->string('referencia', 24)->unique();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagosSimulados');
    }
};
