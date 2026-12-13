<?php

namespace App\Models;

use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\EstadoOrden;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrdenVenta extends ModelBase
{
    protected $table = 'ordenesVenta';

    protected $primaryKey = 'ordenVentaId';

    /** numeroOrden y montoTotal los asigna OrdenVentaService, no el formulario. */
    protected $fillable = ['clienteId', 'fechaOrden', 'direccionEnvio', 'estadoOrdenId'];

    protected function casts(): array
    {
        return [
            'fechaOrden' => 'datetime',
            'montoTotal' => 'decimal:2',
        ];
    }

    /** N:1 — cada orden exige un cliente. */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'clienteId', 'clienteId')->withTrashed();
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoOrden::class, 'estadoOrdenId', 'estadoOrdenId');
    }

    /** 1:N — líneas de la orden. */
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleOrdenVenta::class, 'ordenVentaId', 'ordenVentaId');
    }

    /** 1:N — facturas emitidas para la orden (como máximo una vigente). */
    public function facturas(): HasMany
    {
        return $this->hasMany(Factura::class, 'ordenVentaId', 'ordenVentaId');
    }

    public function tieneDigitales(): bool
    {
        return $this->detalles()->where('modalidadLibroId', ModalidadLibro::idDe(ModalidadLibro::DIGITAL))->exists();
    }

    public function soloDigitales(): bool
    {
        return $this->tieneDigitales()
            && ! $this->detalles()->where('modalidadLibroId', '!=', ModalidadLibro::idDe(ModalidadLibro::DIGITAL))->exists();
    }
}
