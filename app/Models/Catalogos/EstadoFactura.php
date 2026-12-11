<?php

namespace App\Models\Catalogos;

class EstadoFactura extends ModeloCatalogo
{
    public const EMITIDA = 'EMITIDA';

    public const PAGADA = 'PAGADA';

    public const ANULADA = 'ANULADA';

    protected $table = 'estadosFactura';

    protected $primaryKey = 'estadoFacturaId';
}
