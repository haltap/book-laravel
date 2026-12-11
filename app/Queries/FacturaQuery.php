<?php

namespace App\Queries;

use App\Models\Factura;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Listado de facturas compartido por la web y la API. */
class FacturaQuery
{
    public const PARAMETROS = ['q', 'estado', 'metodo_pago', 'fecha_desde', 'fecha_hasta', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexFacturaRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return Factura::query()
            ->with(['orden', 'estado', 'metodoPago'])
            ->when($filtros['q'] ?? null, function (Builder $query, string $texto) {
                $query->where(function (Builder $q) use ($texto) {
                    $q->where('numeroFactura', 'like', "%{$texto}%")
                        ->orWhere('nombreCliente', 'like', "%{$texto}%")
                        ->orWhere('rtnIdentidadCliente', 'like', "%{$texto}%")
                        ->orWhereHas('orden', fn (Builder $o) => $o->where('numeroOrden', 'like', "%{$texto}%"));
                });
            })
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['metodo_pago'] ?? null, fn (Builder $q, string $c) => $q->whereHas('metodoPago', fn (Builder $m) => $m->where('codigo', $c)))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaEmision', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaEmision', '<=', $h))
            ->orderByDesc('facturaId')
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }
}
