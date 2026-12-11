<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogos de valores: estados, tipos, formatos, modalidades y métodos de pago.
 * Todos comparten la estructura <entidad>Id, codigo, nombre, descripcion, activo.
 * Sus registros los carga CatalogosSeeder y el código los busca por "codigo".
 */
return new class extends Migration
{
    /** Tabla => columna de llave primaria. */
    private const CATALOGOS = [
        'estadosRegistro' => 'estadoRegistroId',
        'formatosLibro' => 'formatoLibroId',
        'modalidadesLibro' => 'modalidadLibroId',
        'estadosOrden' => 'estadoOrdenId',
        'estadosFactura' => 'estadoFacturaId',
        'metodosPago' => 'metodoPagoId',
        'estadosReposicion' => 'estadoReposicionId',
        'estadosLicencia' => 'estadoLicenciaId',
        'tiposSeguimiento' => 'tipoSeguimientoId',
        'estadosNotificacion' => 'estadoNotificacionId',
    ];

    public function up(): void
    {
        foreach (self::CATALOGOS as $tabla => $llave) {
            Schema::create($tabla, function (Blueprint $table) use ($tabla, $llave) {
                $table->id($llave);
                $table->string('codigo', 30)->unique();
                $table->string('nombre', 60);
                $table->string('descripcion', 255)->nullable();
                if ($tabla === 'formatosLibro') {
                    // Qué modalidades de venta admite cada formato.
                    $table->boolean('permiteFisico')->default(false);
                    $table->boolean('permiteDigital')->default(false);
                }
                $table->boolean('activo')->default(true);
                $table->dateTime('fechaCreacion')->nullable();
                $table->dateTime('fechaActualizacion')->nullable();
            });
        }
    }

    public function down(): void
    {
        foreach (array_reverse(array_keys(self::CATALOGOS)) as $tabla) {
            Schema::dropIfExists($tabla);
        }
    }
};
