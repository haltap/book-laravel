<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Autores en tabla propia: un libro puede tener varios autores (1FN).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autores', function (Blueprint $table) {
            $table->id('autorId');
            $table->string('nombreCompleto', 150)->unique();
            $table->string('nacionalidad', 60)->nullable();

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
        Schema::dropIfExists('autores');
    }
};
