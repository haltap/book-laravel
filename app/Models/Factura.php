<?php

namespace App\Models;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\MetodoPago;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Factura extends ModelBase
{
    /** Tasa del impuesto sobre ventas (ISV) vigente, en porcentaje. */
    public const TASA_ISV = 15.00;

    protected $table = 'facturas';

    protected $primaryKey = 'facturaId';

    /**
     * Los montos se copian de la orden en FacturaService; impuesto y total son
     * columnas calculadas por la base de datos.
     */
    protected $fillable = [
        'ordenVentaId', 'nombreCliente', 'rtnIdentidadCliente', 'fechaEmision',
        'subtotal', 'descuento', 'tasaImpuesto', 'metodoPagoId', 'estadoFacturaId',
        'fechaPago', 'montoRecibido', 'fechaAnulacion', 'motivoAnulacion',
    ];

    protected function casts(): array
    {
        return [
            'fechaEmision' => 'datetime',
            'fechaPago' => 'datetime',
            'fechaAnulacion' => 'datetime',
            'subtotal' => 'decimal:2',
            'descuento' => 'decimal:2',
            'montoRecibido' => 'decimal:2',
            'tasaImpuesto' => 'decimal:2',
            'impuesto' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /** N:1 — la orden facturada. */
    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenVenta::class, 'ordenVentaId', 'ordenVentaId')->withTrashed();
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoFactura::class, 'estadoFacturaId', 'estadoFacturaId');
    }

    public function metodoPago(): BelongsTo
    {
        return $this->belongsTo(MetodoPago::class, 'metodoPagoId', 'metodoPagoId');
    }

    /** 1:N — copia inmutable de las líneas facturadas. */
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleFactura::class, 'facturaId', 'facturaId');
    }

    /** 1:N — licencias de lectura generadas al pagar. */
    public function licencias(): HasMany
    {
        return $this->hasMany(LicenciaLectura::class, 'facturaId', 'facturaId');
    }
}
