<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SeguimientoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'seguimientoLibroId' => $this->seguimientoLibroId,
            'codigoSolicitud' => $this->codigoSolicitud,
            'tipo' => $this->whenLoaded('tipo', fn () => ['codigo' => $this->tipo->codigo, 'nombre' => $this->tipo->nombre]),
            'estadoNotificacion' => $this->whenLoaded('estadoNotificacion', fn () => [
                'codigo' => $this->estadoNotificacion->codigo,
                'nombre' => $this->estadoNotificacion->nombre,
            ]),
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'clienteId' => $this->cliente->clienteId,
                'codigo' => $this->cliente->codigo,
                'nombreCompleto' => $this->cliente->nombreCompleto,
                'correo' => $this->cliente->correo,
            ]),
            'libro' => $this->whenLoaded('libro', fn () => [
                'libroId' => $this->libro->libroId,
                'isbn' => $this->libro->isbn,
                'titulo' => $this->libro->titulo,
                'existenciasFisicas' => $this->libro->existenciasFisicas,
            ]),
            'fechaRegistro' => $this->fechaRegistro?->toIso8601String(),
            'fechaEnvioCorreo' => $this->fechaEnvioCorreo?->toIso8601String(),
        ];
    }
}
