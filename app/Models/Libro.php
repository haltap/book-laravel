<?php

namespace App\Models;

use App\Models\Catalogos\FormatoLibro;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Libro extends ModelBase
{
    public const DISPONIBLE = 'DISPONIBLE';

    public const AGOTADO = 'AGOTADO';

    /** Con esta cantidad o menos se avisa que quedan pocos ejemplares. */
    public const POCAS_UNIDADES = 3;

    protected $table = 'libros';

    protected $primaryKey = 'libroId';

    protected $fillable = [
        'isbn', 'titulo', 'sinopsis', 'categoriaId', 'formatoLibroId',
        'precioVenta', 'existenciasFisicas', 'rutaArchivoDigital', 'rutaPortada', 'editorial', 'anioPublicacion', 'paginas', 'saga', 'numeroTomo', 'clasificacionEdad', 'edicionVinculadaId',
    ];

    protected function casts(): array
    {
        return [
            'precioVenta' => 'decimal:2',
            'existenciasFisicas' => 'integer',
        ];
    }

    public const CLASIFICACIONES = [
        0 => 'Todo público',
        7 => 'Más de 7 años',
        13 => 'Más de 13 años',
        16 => 'Más de 16 años',
        18 => 'Más de 18 años',
    ];

    protected static function booted(): void
    {
        parent::booted();
        // Al eliminar un libro su otra edición queda libre para vincularse con otro.
        static::deleting(function (Libro $libro) {
            if ($libro->edicionVinculadaId !== null) {
                static::whereKey($libro->edicionVinculadaId)->update(['edicionVinculadaId' => null]);
            }
        });
    }

    /** 1:1 — la otra edición del mismo libro (impresa ↔ digital), si se vinculó. */
    public function edicionVinculada(): BelongsTo
    {
        return $this->belongsTo(self::class, 'edicionVinculadaId', 'libroId');
    }

    /** Solo un libro impreso o solo digital (no híbrido) puede vincularse con su otra edición. */
    public function admiteVinculo(): bool
    {
        $formato = $this->formato;

        return $formato !== null && $formato->permiteFisico !== $formato->permiteDigital;
    }

    /** N:M — 0..N etiquetas (catálogo de etiquetas). */
    public function etiquetas(): BelongsToMany
    {
        return $this->belongsToMany(Etiqueta::class, 'librosEtiquetas', 'libroId', 'etiquetaId')
            ->withTimestamps('fechaCreacion', 'fechaActualizacion')
            ->orderBy('nombre');
    }

    /** Nombres de las etiquetas del libro. @return array<int, string> */
    public function listaEtiquetas(): array
    {
        return $this->etiquetas->pluck('nombre')->all();
    }

    /** N:1 — cada libro exige una categoría. */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoriaId', 'categoriaId')->withTrashed();
    }

    /** N:1 — formato físico, digital o híbrido. */
    public function formato(): BelongsTo
    {
        return $this->belongsTo(FormatoLibro::class, 'formatoLibroId', 'formatoLibroId');
    }

    /** N:M — 1..N autores ordenados por autoría. */
    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(Autor::class, 'librosAutores', 'libroId', 'autorId')
            ->withPivot('ordenAutoria')
            ->withTimestamps('fechaCreacion', 'fechaActualizacion')
            ->orderByPivot('ordenAutoria')
            ->withTrashed();
    }

    public function reposiciones(): HasMany
    {
        return $this->hasMany(ReposicionInventario::class, 'libroId', 'libroId');
    }

    public function seguimientos(): HasMany
    {
        return $this->hasMany(SeguimientoLibro::class, 'libroId', 'libroId');
    }

    /**
     * Disponibilidad calculada (no se guarda en la tabla): un libro con formato
     * físico y sin existencias está AGOTADO; los solo digitales siempre están disponibles.
     */
    protected function disponibilidad(): Attribute
    {
        return Attribute::get(fn () => $this->formato?->permiteFisico && $this->existenciasFisicas === 0
            ? self::AGOTADO
            : self::DISPONIBLE);
    }

    /** Texto para listas de selección: distingue agotado, pocas unidades y solo digital. */
    protected function textoExistencias(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            ! $this->formato?->permiteFisico => 'solo digital',
            $this->existenciasFisicas === 0 => 'agotado',
            $this->existenciasFisicas <= self::POCAS_UNIDADES => 'pocas unidades: '.$this->existenciasFisicas,
            default => $this->existenciasFisicas.' en existencia',
        });
    }
}
