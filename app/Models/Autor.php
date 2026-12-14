<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Autor extends ModelBase
{
    protected $table = 'autores';

    protected $primaryKey = 'autorId';

    protected $fillable = ['nombreCompleto', 'nacionalidad', 'biografia', 'anioNacimiento', 'fechaNacimiento', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'fechaNacimiento' => 'date'];
    }

    /** N:M — un autor escribe 0..N libros (pivote librosAutores). */
    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'librosAutores', 'autorId', 'libroId')
            ->withPivot('ordenAutoria')
            ->withTimestamps('fechaCreacion', 'fechaActualizacion');
    }
}
