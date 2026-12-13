<?php

namespace App\Queries;

use App\Models\OrdenVenta;
use App\Support\Busqueda;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Listado de órdenes compartido por la pantalla web y la API:
 * búsqueda libre, filtros y paginación del lado del servidor.
 */
class OrdenVentaQuery
{
    /** Parámetros que se conservan en los enlaces de paginación. */
    /** Criterios de orden: clave => etiqueta (la pantalla y la validación leen estas claves). */
    public const ORDENES = ['recientes' => 'Más recientes', 'antiguas' => 'Más antiguas', 'numero' => 'Número de orden'];

    /** clave => [columna, dirección]. */
    public const ORDENES_SQL = ['recientes' => ['ordenVentaId', 'desc'], 'antiguas' => ['ordenVentaId', 'asc'], 'numero' => ['numeroOrden', 'asc']];

    public const PARAMETROS = ['q', 'estado', 'modalidad', 'fecha_desde', 'fecha_hasta', 'orden', 'per_page'];

    /**
     * @param  array<string, mixed>  $filtros  datos ya validados por IndexOrdenVentaRequest
     */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        $porPagina = (int) ($filtros['per_page'] ?? 15);

        return OrdenVenta::query()
            ->with(['cliente.usuario', 'estado'])
            ->withCount('detalles')
            // Búsqueda agrupada: los OR no se escapan de los demás filtros.
            ->when($filtros['q'] ?? null, fn (Builder $query, string $texto) => Busqueda::aplicar($query, $texto, ['numeroOrden'], ['cliente' => ['nombreCompleto', 'codigo'], 'detalles.libro' => ['titulo', 'isbn']]))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $estado) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $estado)))
            ->when($filtros['modalidad'] ?? null, fn (Builder $q, string $modalidad) => $q->whereHas('detalles.modalidad', fn (Builder $m) => $m->where('codigo', $modalidad)))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $desde) => $q->whereDate('fechaOrden', '>=', $desde))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $hasta) => $q->whereDate('fechaOrden', '<=', $hasta))
            ->tap(fn (Builder $q) => Busqueda::ordenar($q, $filtros['orden'] ?? null, self::ORDENES_SQL, 'recientes'))
            ->paginate($porPagina)
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($valor) => $valor !== null && $valor !== ''
            ));
    }
}
