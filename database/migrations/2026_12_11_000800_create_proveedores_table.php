<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Proveedores de ejemplares físicos (catálogo de apoyo).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id('proveedorId');
            $table->string('codigo', 20)->unique();
            $table->string('razonSocial', 150)->index();
            $table->string('rtn', 14)->unique();
            $table->string('nombreContacto', 150)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('correo', 150)->nullable();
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

        RestriccionSql::check('proveedores', 'ckProveedoresRtn', "rtn REGEXP '^[0-9]{14}$'");
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
