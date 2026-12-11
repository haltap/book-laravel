<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Categorías y colecciones (catálogo de apoyo).
 * Relación: una categoría tiene 0..N libros; cada libro exige 1 categoría.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id('categoriaId');
            $table->string('codigo', 20)->unique();
            $table->string('nombre', 100)->unique();
            $table->string('descripcion', 500)->nullable();
            $table->string('seccionTienda', 60)->nullable();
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
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
