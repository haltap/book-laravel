<?php

namespace App\Models\Catalogos;

class TipoSeguimiento extends ModeloCatalogo
{
    public const FAVORITO = 'FAVORITO';

    public const EN_ESPERA = 'EN_ESPERA';

    protected $table = 'tiposSeguimiento';

    protected $primaryKey = 'tipoSeguimientoId';
}
