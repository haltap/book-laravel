<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Etiqueta extends ModelBase
{
    protected $table = 'etiquetas';

    protected $primaryKey = 'etiquetaId';

    protected $fillable = ['nombre', 'descripcion'];

    /** N:M — la etiqueta se asigna a 0..N libros. */
    public function libros(): BelongsToMany
    {
        return $this->belongsToMany(Libro::class, 'librosEtiquetas', 'etiquetaId', 'libroId')
            ->withTimestamps('fechaCreacion', 'fechaActualizacion');
    }
}
