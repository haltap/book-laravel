<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LicenciaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'licenciaLecturaId' => $this->licenciaLecturaId,
            'codigoLicencia' => $this->codigoLicencia,
            'estado' => $this->whenLoaded('estado', fn () => ['codigo' => $this->estado->codigo, 'nombre' => $this->estado->nombre]),
            'etapaLectura' => $this->etapaLectura,
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'clienteId' => $this->cliente->clienteId,
                'codigo' => $this->cliente->codigo,
                'nombreCompleto' => $this->cliente->nombreCompleto,
            ]),
            'libro' => $this->whenLoaded('libro', fn () => [
                'libroId' => $this->libro->libroId,
                'isbn' => $this->libro->isbn,
                'titulo' => $this->libro->titulo,
            ]),
            'factura' => $this->whenLoaded('factura', fn () => [
                'facturaId' => $this->factura->facturaId,
                'numeroFactura' => $this->factura->numeroFactura,
            ]),
            'paginaActual' => $this->paginaActual,
            'porcentajeAvance' => $this->porcentajeAvance,
            'fechaActivacion' => $this->fechaActivacion?->toIso8601String(),
            'fechaUltimoAcceso' => $this->fechaUltimoAcceso?->toIso8601String(),
            'fechaRevocacion' => $this->fechaRevocacion?->toIso8601String(),
        ];
    }
}
