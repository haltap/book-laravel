<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FacturaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'facturaId' => $this->facturaId,
            'numeroFactura' => $this->numeroFactura,
            'fechaEmision' => $this->fechaEmision?->toIso8601String(),
            'estado' => $this->whenLoaded('estado', fn () => ['codigo' => $this->estado->codigo, 'nombre' => $this->estado->nombre]),
            'metodoPago' => $this->whenLoaded('metodoPago', fn () => ['codigo' => $this->metodoPago->codigo, 'nombre' => $this->metodoPago->nombre]),
            'orden' => $this->whenLoaded('orden', fn () => [
                'ordenVentaId' => $this->orden->ordenVentaId,
                'numeroOrden' => $this->orden->numeroOrden,
            ]),
            'nombreCliente' => $this->nombreCliente,
            'rtnIdentidadCliente' => $this->rtnIdentidadCliente,
            'subtotal' => $this->subtotal,
            'descuento' => $this->descuento,
            'tasaImpuesto' => $this->tasaImpuesto,
            'impuesto' => $this->impuesto,
            'total' => $this->total,
            'fechaPago' => $this->fechaPago?->toIso8601String(),
            'montoRecibido' => $this->montoRecibido,
            'cambio' => $this->montoRecibido === null ? null : number_format((float) $this->montoRecibido - (float) $this->total, 2, '.', ''),
            'fechaAnulacion' => $this->fechaAnulacion?->toIso8601String(),
            'motivoAnulacion' => $this->motivoAnulacion,
            'detalles' => $this->whenLoaded('detalles', fn () => $this->detalles->map(fn ($d) => [
                'libroId' => $d->libroId,
                'isbn' => $d->isbn,
                'titulo' => $d->tituloLibro,
                'modalidad' => $d->modalidad?->codigo,
                'cantidad' => $d->cantidad,
                'precioUnitario' => $d->precioUnitario,
                'subtotalLinea' => $d->subtotalLinea,
            ])),
            'licencias' => $this->whenLoaded('licencias', fn () => $this->licencias->map(fn ($l) => [
                'codigoLicencia' => $l->codigoLicencia,
                'libroId' => $l->libroId,
                'estado' => $l->estado?->codigo,
            ])),
        ];
    }
}
