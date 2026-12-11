<?php

namespace App\Models;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends ModelBase
{
    protected $table = 'categorias';

    protected $primaryKey = 'categoriaId';

    protected $fillable = ['codigo', 'nombre', 'descripcion', 'seccionTienda', 'estadoRegistroId'];

    /** N:1 — cada categoría tiene un estado (activa/inactiva). */
    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoRegistro::class, 'estadoRegistroId', 'estadoRegistroId');
    }

    /** 1:N — una categoría agrupa 0..N libros. */
    public function libros(): HasMany
    {
        return $this->hasMany(Libro::class, 'categoriaId', 'categoriaId');
    }
}
