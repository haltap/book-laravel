<?php

namespace App\Models\Catalogos;

class EstadoRegistro extends ModeloCatalogo
{
    public const ACTIVO = 'ACTIVO';

    public const INACTIVO = 'INACTIVO';

    protected $table = 'estadosRegistro';

    protected $primaryKey = 'estadoRegistroId';
}
