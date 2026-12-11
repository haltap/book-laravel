<?php

namespace App\Models\Catalogos;

class FormatoLibro extends ModeloCatalogo
{
    public const FISICO = 'FISICO';

    public const DIGITAL = 'DIGITAL';

    public const HIBRIDO = 'HIBRIDO';

    protected $table = 'formatosLibro';

    protected $primaryKey = 'formatoLibroId';

    protected $fillable = ['codigo', 'nombre', 'descripcion', 'permiteFisico', 'permiteDigital', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'permiteFisico' => 'boolean', 'permiteDigital' => 'boolean'];
    }
}
