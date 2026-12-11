<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Sagas o series: el nombre agrupa los tomos y numeroTomo los ordena. Ambos son opcionales. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->string('saga', 120)->nullable()->index();
            $table->unsignedSmallInteger('numeroTomo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropIndex(['saga']);
            $table->dropColumn(['saga', 'numeroTomo']);
        });
    }
};
