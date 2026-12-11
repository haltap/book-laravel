<?php

namespace App\Models\Catalogos;

class EstadoNotificacion extends ModeloCatalogo
{
    public const PENDIENTE = 'PENDIENTE';

    public const NOTIFICADO = 'NOTIFICADO';

    public const COMPRADO = 'COMPRADO';

    protected $table = 'estadosNotificacion';

    protected $primaryKey = 'estadoNotificacionId';
}
