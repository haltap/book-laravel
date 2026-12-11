<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Intento de pago con tarjeta de prueba. Nunca guarda el número completo ni el CVV. */
class PagoSimulado extends ModelBase
{
    public const APROBADO = 'APROBADO';

    public const RECHAZADO = 'RECHAZADO';

    protected $table = 'pagosSimulados';

    protected $primaryKey = 'pagoSimuladoId';

    protected $fillable = ['ordenVentaId', 'facturaId', 'marca', 'ultimosCuatro', 'monto', 'resultado', 'motivo', 'referencia'];

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenVenta::class, 'ordenVentaId', 'ordenVentaId');
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'facturaId', 'facturaId');
    }

    public function aprobado(): bool
    {
        return $this->resultado === self::APROBADO;
    }
}
