<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Etiquetas de los libros como catálogo propio. Relación N:M: un libro tiene 0..N etiquetas y
 * una etiqueta se asigna a 0..N libros. Las etiquetas que antes se escribían como texto separado
 * por comas en libros.etiquetas se convierten en registros y se asignan a sus libros.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etiquetas', function (Blueprint $table) {
            $table->id('etiquetaId');
            $table->string('nombre', 40)->unique();
            $table->string('descripcion', 200)->nullable();

            $table->integer('creadoPor');
            $table->integer('eliminadoPor')->nullable();
            $table->integer('actualizadoPor')->nullable();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();
            $table->softDeletes('fechaEliminacion');
        });

        // Pivote simple (como librosAutores): la pareja (libroId, etiquetaId) es única.
        Schema::create('librosEtiquetas', function (Blueprint $table) {
            $table->foreignId('libroId')
                ->constrained('libros', 'libroId')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('etiquetaId')->index()
                ->constrained('etiquetas', 'etiquetaId')
                ->cascadeOnUpdate()->restrictOnDelete();
            $table->dateTime('fechaCreacion')->nullable();
            $table->dateTime('fechaActualizacion')->nullable();

            $table->primary(['libroId', 'etiquetaId']);
        });

        $this->migrarTextoActual();

        Schema::table('libros', function (Blueprint $table) {
            $table->dropColumn('etiquetas');
        });
    }

    private function migrarTextoActual(): void
    {
        $actor = (int) (DB::table('users')->min('id') ?: 1);
        $ahora = now();
        $ids = [];

        foreach (DB::table('libros')->whereNotNull('etiquetas')->get(['libroId', 'etiquetas']) as $libro) {
            $nombres = collect(explode(',', (string) $libro->etiquetas))
                ->map(fn ($n) => mb_substr(trim($n), 0, 40))->filter()
                ->unique(fn ($n) => mb_strtolower($n));

            foreach ($nombres as $nombre) {
                $clave = mb_strtolower($nombre);
                $ids[$clave] ??= DB::table('etiquetas')->insertGetId([
                    'nombre' => $nombre, 'creadoPor' => $actor, 'fechaCreacion' => $ahora, 'fechaActualizacion' => $ahora,
                ], 'etiquetaId');
                DB::table('librosEtiquetas')->insert([
                    'libroId' => $libro->libroId, 'etiquetaId' => $ids[$clave], 'fechaCreacion' => $ahora, 'fechaActualizacion' => $ahora,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('libros', function (Blueprint $table) {
            $table->string('etiquetas', 255)->nullable();
        });
        Schema::dropIfExists('librosEtiquetas');
        Schema::dropIfExists('etiquetas');
    }
};
