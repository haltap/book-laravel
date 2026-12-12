<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Vínculo entre la edición impresa y la digital de un mismo libro. Cada una conserva su ISBN,
 * su precio y sus existencias; el vínculo es simétrico (A apunta a B y B apunta a A) y 1 a 1.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->foreignId('edicionVinculadaId')->nullable()->unique()->after('numeroTomo')
                ->constrained('libros', 'libroId')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->dropConstrainedForeignId('edicionVinculadaId');
        });
    }
};
