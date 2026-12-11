<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Clientes registrados (catálogo de apoyo).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id('clienteId');
            $table->string('codigo', 20)->unique();
            $table->string('nombreCompleto', 150)->index();
            $table->string('rtnIdentidad', 20)->nullable()->unique()->comment('RTN (14) o DNI (13 dígitos)');
            $table->string('correo', 150)->unique();
            $table->string('telefono', 20)->nullable();
            $table->string('direccionEnvio', 255)->nullable();
            $table->foreignId('estadoRegistroId')->index()
                ->constrained('estadosRegistro', 'estadoRegistroId')
                ->cascadeOnUpdate()->restrictOnDelete();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');
        });

        RestriccionSql::check('clientes', 'ckClientesRtnIdentidad', "rtnIdentidad IS NULL OR rtnIdentidad REGEXP '^[0-9]{13,14}$'");
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
