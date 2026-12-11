<?php

namespace App\Models;

use App\Models\Catalogos\ModalidadLibro;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Línea facturada. Excepción a ModelBase: es una copia inmutable que pertenece a
 * la factura; nunca se edita ni se elimina (la factura se anula).
 */
class DetalleFactura extends Model
{
    public const CREATED_AT = 'fechaCreacion';

    public const UPDATED_AT = 'fechaActualizacion';

    protected $table = 'detalleFacturas';

    protected $primaryKey = 'detalleFacturaId';

    protected $fillable = ['libroId', 'modalidadLibroId', 'isbn', 'tituloLibro', 'cantidad', 'precioUnitario'];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'precioUnitario' => 'decimal:2',
            'subtotalLinea' => 'decimal:2',
        ];
    }

    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class, 'facturaId', 'facturaId');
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
