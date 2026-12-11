<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Datos de la edición impresa: editorial, año y número de páginas. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->string('editorial', 120)->nullable()->after('titulo')->index();
            $table->unsignedSmallInteger('anioPublicacion')->nullable()->after('editorial')->index();
            $table->unsignedSmallInteger('paginas')->nullable()->after('anioPublicacion');
        });
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropColumn(['editorial', 'anioPublicacion', 'paginas']);
        });
    }
};
