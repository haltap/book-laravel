<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReposicionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reposicionInventarioId' => $this->reposicionInventarioId,
            'numeroEntrada' => $this->numeroEntrada,
            'estado' => $this->whenLoaded('estado', fn () => ['codigo' => $this->estado->codigo, 'nombre' => $this->estado->nombre]),
            'proveedor' => $this->whenLoaded('proveedor', fn () => [
                'proveedorId' => $this->proveedor->proveedorId,
                'codigo' => $this->proveedor->codigo,
                'razonSocial' => $this->proveedor->razonSocial,
            ]),
            'libro' => $this->whenLoaded('libro', fn () => [
                'libroId' => $this->libro->libroId,
                'isbn' => $this->libro->isbn,
                'titulo' => $this->libro->titulo,
                'existenciasFisicas' => $this->libro->existenciasFisicas,
            ]),
            'cantidadRecibida' => $this->cantidadRecibida,
            'costoUnitario' => $this->costoUnitario,
            'costoTotal' => $this->costoTotal,
            'numeroDocumentoProveedor' => $this->numeroDocumentoProveedor,
            'fechaRecepcion' => $this->fechaRecepcion?->toIso8601String(),
            'fechaConfirmacion' => $this->fechaConfirmacion?->toIso8601String(),
            'clientesAvisados' => $this->when(isset($this->clientesAvisados), fn () => $this->clientesAvisados),
        ];
    }
}
