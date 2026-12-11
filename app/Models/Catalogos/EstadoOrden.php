<?php

namespace App\Models\Catalogos;

class EstadoOrden extends ModeloCatalogo
{
    public const PENDIENTE = 'PENDIENTE';

    public const CONFIRMADA = 'CONFIRMADA';

    public const FACTURADA = 'FACTURADA';

    public const ENVIADA = 'ENVIADA';

    public const ENTREGADA = 'ENTREGADA';

    public const CANCELADA = 'CANCELADA';

    protected $table = 'estadosOrden';

    protected $primaryKey = 'estadoOrdenId';
}
