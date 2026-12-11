<?php

use App\Support\RestriccionSql;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Libros (catálogo de apoyo).
 * La disponibilidad (disponible/agotado) NO se guarda: se calcula a partir del
 * formato y de existenciasFisicas, así no puede quedar desactualizada (3FN).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id('libroId');
            $table->string('isbn', 13)->unique()->comment('ISBN-10 o ISBN-13 sin guiones');
            $table->string('titulo', 200)->index();
            $table->foreignId('categoriaId')->index()
                ->constrained('categorias', 'categoriaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('formatoLibroId')->index()
                ->constrained('formatosLibro', 'formatoLibroId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->decimal('precioVenta', 10, 2);
            $table->unsignedInteger('existenciasFisicas')->default(0)->index();
            $table->string('rutaArchivoDigital', 255)->nullable()->comment('Ruta en almacenamiento privado');

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');
        });

        RestriccionSql::check('libros', 'ckLibrosIsbn', "isbn REGEXP '^([0-9]{9}[0-9X]|[0-9]{13})$'");
        RestriccionSql::check('libros', 'ckLibrosPrecioVenta', 'precioVenta >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
