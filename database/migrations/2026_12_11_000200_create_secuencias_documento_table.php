<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Numeración correlativa de documentos (órdenes, facturas, entradas, solicitudes...).
 * El servicio de numeración bloquea la fila (lockForUpdate) para que dos ventas
 * simultáneas nunca reciban el mismo número.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('secuenciasDocumento', function (Blueprint $table) {
            $table->id('secuenciaDocumentoId');
            $table->string('codigo', 30)->unique();
            $table->string('nombre', 60);
            $table->string('prefijo', 20);
            $table->unsignedTinyInteger('longitudNumero')->default(8);
            $table->unsignedBigInteger('siguienteNumero')->default(1);
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('secuenciasDocumento');
    }
};
