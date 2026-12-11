<?php

namespace App\Models\Catalogos;

class MetodoPago extends ModeloCatalogo
{
    public const EFECTIVO = 'EFECTIVO';

    public const TARJETA = 'TARJETA';

    public const TRANSFERENCIA = 'TRANSFERENCIA';

    protected $table = 'metodosPago';

    protected $primaryKey = 'metodoPagoId';
}
