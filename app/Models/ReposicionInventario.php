<?php

namespace App\Models;

use App\Models\Catalogos\EstadoReposicion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReposicionInventario extends ModelBase
{
    protected $table = 'reposicionesInventario';

    protected $primaryKey = 'reposicionInventarioId';

    /** numeroEntrada lo asigna el servicio; costoTotal lo calcula la base de datos. */
    protected $fillable = [
        'proveedorId', 'libroId', 'cantidadRecibida', 'costoUnitario',
        'numeroDocumentoProveedor', 'fechaRecepcion', 'estadoReposicionId', 'fechaConfirmacion',
    ];

    protected function casts(): array
    {
        return [
            'cantidadRecibida' => 'integer',
            'costoUnitario' => 'decimal:2',
            'costoTotal' => 'decimal:2',
            'fechaRecepcion' => 'datetime',
            'fechaConfirmacion' => 'datetime',
        ];
    }

    public function proveedor(): BelongsTo
    {
        return $this->belongsTo(Proveedor::class, 'proveedorId', 'proveedorId')->withTrashed();
    }

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libroId', 'libroId')->withTrashed();
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoReposicion::class, 'estadoReposicionId', 'estadoReposicionId');
    }
}
