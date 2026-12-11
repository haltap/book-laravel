<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Clasificación por edad (0, 7, 13, 16 o 18) y etiquetas libres separadas por comas. Ambas opcionales. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->unsignedTinyInteger('clasificacionEdad')->nullable();
            $table->string('etiquetas', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropColumn(['clasificacionEdad', 'etiquetas']);
        });
    }
};
