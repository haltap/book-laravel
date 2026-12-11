<?php

namespace App\Models\Catalogos;

class EstadoLicencia extends ModeloCatalogo
{
    public const ACTIVA = 'ACTIVA';

    public const REVOCADA = 'REVOCADA';

    protected $table = 'estadosLicencia';

    protected $primaryKey = 'estadoLicenciaId';
}
