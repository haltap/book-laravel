<?php

namespace App\Models;

use App\Models\Catalogos\ModalidadLibro;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Línea de una orden. Excepción a ModelBase: pertenece a la orden y se reemplaza
 * con ella mientras está PENDIENTE; la auditoría y el borrado suave son de la orden.
 */
class DetalleOrdenVenta extends Model
{
    public const CREATED_AT = 'fechaCreacion';

    public const UPDATED_AT = 'fechaActualizacion';

    protected $table = 'detalleOrdenesVenta';

    protected $primaryKey = 'detalleOrdenVentaId';

    /** subtotalLinea lo calcula la base de datos (columna generada). */
    protected $fillable = ['libroId', 'modalidadLibroId', 'cantidad', 'precioUnitario'];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precioUnitario' => 'decimal:2',
            'subtotalLinea' => 'decimal:2',
        ];
    }

    public function orden(): BelongsTo
    {
        return $this->belongsTo(OrdenVenta::class, 'ordenVentaId', 'ordenVentaId');
    }

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libroId', 'libroId')->withTrashed();
    }

    public function modalidad(): BelongsTo
    {
        return $this->belongsTo(ModalidadLibro::class, 'modalidadLibroId', 'modalidadLibroId');
    }
}
