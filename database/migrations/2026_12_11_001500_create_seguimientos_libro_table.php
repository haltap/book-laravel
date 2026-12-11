<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 5: Favoritos y lista de espera.
 * Un cliente puede seguir un libro una vez por tipo (favorito / en espera).
 * Al confirmarse una reposición, las solicitudes EN_ESPERA pendientes del libro
 * reciben un correo y pasan a NOTIFICADO.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientosLibro', function (Blueprint $table) {
            $table->id('seguimientoLibroId');
            $table->string('codigoSolicitud', 20)->unique();
            $table->foreignId('clienteId')
                ->constrained('clientes', 'clienteId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('libroId')
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('tipoSeguimientoId')->index()
                ->constrained('tiposSeguimiento', 'tipoSeguimientoId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('estadoNotificacionId')->index()
                ->constrained('estadosNotificacion', 'estadoNotificacionId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaRegistro')->index();
            $table->dateTime('fechaEnvioCorreo')->nullable();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');

            $table->unique(['clienteId', 'libroId', 'tipoSeguimientoId'], 'uqSeguimientosClienteLibroTipo');
            $table->index(['libroId', 'tipoSeguimientoId', 'estadoNotificacionId'], 'idxSeguimientosPorNotificar');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientosLibro');
    }
};
