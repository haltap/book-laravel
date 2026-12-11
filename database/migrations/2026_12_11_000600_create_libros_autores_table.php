<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pivote N:M libros-autores. Un libro tiene 1..N autores y un autor 0..N libros.
 * Es una pivote simple (sin auditoría ni borrado suave): se sincroniza desde el
 * formulario del libro y la pareja (libroId, autorId) es única.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('librosAutores', function (Blueprint $table) {
            $table->foreignId('libroId')
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('autorId')->index()
                ->constrained('autores', 'autorId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->unsignedTinyInteger('ordenAutoria')->default(1)->comment('1 = autor principal');
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();

            $table->primary(['libroId', 'autorId']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('librosAutores');
    }
};
