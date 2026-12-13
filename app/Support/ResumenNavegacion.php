<?php

namespace App\Support;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\OrdenVenta;
use App\Models\SeguimientoLibro;
use App\Models\User;

/** Contadores discretos de la barra del cliente: favoritos, deseados y pedidos por pagar. Solo lectura, sin crear fichas. */
class ResumenNavegacion
{
    /** @return array{favoritos: int, deseados: int, porPagar: int} */
    public static function de(?User $usuario): array
    {
        if ($usuario === null || $usuario->esAdmin() || $usuario->clienteId === null) {
            return ['favoritos' => 0, 'deseados' => 0, 'porPagar' => 0];
        }

        return [
            'favoritos' => self::contar($usuario->clienteId, TipoSeguimiento::FAVORITO),
            'deseados' => self::contar($usuario->clienteId, TipoSeguimiento::EN_ESPERA),
            'porPagar' => OrdenVenta::where('clienteId', $usuario->clienteId)
                ->where('estadoOrdenId', EstadoOrden::idDe(EstadoOrden::PENDIENTE))->count(),
        ];
    }

    private static function contar(int $clienteId, string $tipo): int
    {
        return SeguimientoLibro::where('clienteId', $clienteId)->whereHas('libro')
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe($tipo))->count();
    }
}
