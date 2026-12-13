<?php

namespace App\Support;

use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\SeguimientoLibro;
use App\Models\User;

/** Qué libros tiene marcados el cliente, para pintar los botones. */
class Guardados
{
    /** @return array{favoritos: array<int, int>, deseados: array<int, int>} ids de libro */
    public static function de(?User $usuario): array
    {
        if ($usuario === null || $usuario->esAdmin() || $usuario->clienteId === null) {
            return ['favoritos' => [], 'deseados' => []];
        }
        $propios = SeguimientoLibro::where('clienteId', $usuario->clienteId);
        $de = fn (string $tipo) => (clone $propios)->where('tipoSeguimientoId', TipoSeguimiento::idDe($tipo));

        return [
            'favoritos' => $de(TipoSeguimiento::FAVORITO)->pluck('libroId')->all(),
            // Un aviso ya enviado (o comprado) deja de contar: se puede volver a pedir.
            'deseados' => $de(TipoSeguimiento::EN_ESPERA)
                ->where('estadoNotificacionId', EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE))->pluck('libroId')->all(),
        ];
    }
}
