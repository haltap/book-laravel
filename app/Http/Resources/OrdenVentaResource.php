<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Forma JSON de una orden en la API: solo campos previstos, sin auditoría interna. */
class OrdenVentaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'ordenVentaId' => $this->ordenVentaId,
            'numeroOrden' => $this->numeroOrden,
            'fechaOrden' => $this->fechaOrden?->toIso8601String(),
            'estado' => $this->whenLoaded('estado', fn () => [
                'codigo' => $this->estado->codigo,
                'nombre' => $this->estado->nombre,
            ]),
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'clienteId' => $this->cliente->clienteId,
                'codigo' => $this->cliente->codigo,
                'nombreCompleto' => $this->cliente->nombreCompleto,
            ]),
            'direccionEnvio' => $this->direccionEnvio,
            'montoTotal' => $this->montoTotal,
            'cantidadLineas' => $this->whenCounted('detalles'),
            'detalles' => $this->whenLoaded('detalles', fn () => $this->detalles->map(fn ($d) => [
                'detalleOrdenVentaId' => $d->detalleOrdenVentaId,
                'libroId' => $d->libroId,
                'isbn' => $d->libro?->isbn,
                'titulo' => $d->libro?->titulo,
                'modalidad' => $d->modalidad?->codigo,
                'cantidad' => $d->cantidad,
                'precioUnitario' => $d->precioUnitario,
                'subtotalLinea' => $d->subtotalLinea,
            ])),
            'fechaCreacion' => $this->fechaCreacion?->toIso8601String(),
            'fechaActualizacion' => $this->fechaActualizacion?->toIso8601String(),
        ];
    }
}
