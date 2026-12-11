<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Ficha completa de autores (reseña, nacimiento, retrato, estado) y proveedores (dirección, notas). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('autores', function (Blueprint $table) {
            $table->text('biografia')->nullable();
            $table->unsignedSmallInteger('anioNacimiento')->nullable();
            $table->string('rutaFoto', 255)->nullable();
            $table->boolean('activo')->default(true)->index();
        });

        Schema::table('proveedores', function (Blueprint $table) {
            $table->string('direccion', 255)->nullable();
            $table->string('ciudad', 80)->nullable();
            $table->text('notas')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('autores', function (Blueprint $table) {
            $table->dropColumn(['biografia', 'anioNacimiento', 'rutaFoto', 'activo']);
        });
        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn(['direccion', 'ciudad', 'notas']);
        });
    }
};
