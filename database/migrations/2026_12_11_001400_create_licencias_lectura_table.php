<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Módulo 4: Biblioteca digital y accesos de lectura.
 * Una licencia une un cliente con un libro digital comprado y la factura pagada
 * que la originó. Un cliente tiene como máximo 1 licencia por libro (único compuesto).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licenciasLectura', function (Blueprint $table) {
            $table->id('licenciaLecturaId');
            $table->string('codigoLicencia', 30)->unique();
            $table->foreignId('clienteId')
                ->constrained('clientes', 'clienteId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('libroId')->index()
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('facturaId')->index()
                ->constrained('facturas', 'facturaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaActivacion');
            $table->dateTime('fechaUltimoAcceso')->nullable();
            $table->unsignedInteger('paginaActual')->default(0);
            $table->decimal('porcentajeAvance', 5, 2)->default(0)->index();
            $table->foreignId('estadoLicenciaId')->index()
                ->constrained('estadosLicencia', 'estadoLicenciaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaRevocacion')->nullable();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');

            $table->unique(['clienteId', 'libroId'], 'uqLicenciasClienteLibro');
        });

        RestriccionSql::check('licenciasLectura', 'ckLicenciasPorcentajeAvance', 'porcentajeAvance BETWEEN 0 AND 100');
    }

    public function down(): void
    {
        Schema::dropIfExists('licenciasLectura');
    }
};
