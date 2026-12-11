<?php

namespace App\Models\Catalogos;

class EstadoReposicion extends ModeloCatalogo
{
    public const BORRADOR = 'BORRADOR';

    public const CONFIRMADA = 'CONFIRMADA';

    public const ANULADA = 'ANULADA';

    protected $table = 'estadosReposicion';

    protected $primaryKey = 'estadoReposicionId';
}
