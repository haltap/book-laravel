<?php

namespace App\Queries;

use App\Models\Factura;
use App\Support\Busqueda;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Listado de facturas compartido por la web y la API. */
class FacturaQuery
{
    /** Criterios de orden: clave => etiqueta (la pantalla y la validación leen estas claves). */
    public const ORDENES = ['recientes' => 'Más recientes', 'antiguas' => 'Más antiguas', 'mayor' => 'Mayor total', 'menor' => 'Menor total', 'cliente' => 'Cliente A–Z'];

    /** clave => [columna, dirección]. */
    public const ORDENES_SQL = ['recientes' => ['facturaId', 'desc'], 'antiguas' => ['facturaId', 'asc'], 'mayor' => ['total', 'desc'], 'menor' => ['total', 'asc'], 'cliente' => ['nombreCliente', 'asc']];

    public const PARAMETROS = ['q', 'estado', 'metodo_pago', 'fecha_desde', 'fecha_hasta', 'orden', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexFacturaRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return Factura::query()
            ->with(['orden.cliente.usuario', 'estado', 'metodoPago'])
            ->when($filtros['q'] ?? null, fn (Builder $query, string $texto) => Busqueda::aplicar($query, $texto, ['numeroFactura', 'nombreCliente', 'rtnIdentidadCliente'], ['orden' => ['numeroOrden'], 'estado' => ['nombre'], 'metodoPago' => ['nombre']]))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['metodo_pago'] ?? null, fn (Builder $q, string $c) => $q->whereHas('metodoPago', fn (Builder $m) => $m->where('codigo', $c)))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaEmision', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaEmision', '<=', $h))
            ->tap(fn (Builder $q) => Busqueda::ordenar($q, $filtros['orden'] ?? null, self::ORDENES_SQL, 'recientes'))
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }
}
