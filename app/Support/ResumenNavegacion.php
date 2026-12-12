<?php

namespace App\Support;

use App\Models\Catalogos\EstadoOrden;
use App\Models\OrdenVenta;
use App\Models\SeguimientoLibro;
use App\Models\User;

/** Contadores discretos de la barra del cliente: guardados (favoritos y espera) y pedidos por pagar. Solo lectura, sin crear fichas. */
class ResumenNavegacion
{
    /** @return array{guardados: int, porPagar: int} */
    public static function de(?User $usuario): array
    {
        if ($usuario === null || $usuario->esAdmin() || $usuario->clienteId === null) {
            return ['guardados' => 0, 'porPagar' => 0];
        }

        return [
            'guardados' => SeguimientoLibro::where('clienteId', $usuario->clienteId)->whereHas('libro')->count(),
            'porPagar' => OrdenVenta::where('clienteId', $usuario->clienteId)
                ->where('estadoOrdenId', EstadoOrden::idDe(EstadoOrden::PENDIENTE))->count(),
        ];
    }
}
