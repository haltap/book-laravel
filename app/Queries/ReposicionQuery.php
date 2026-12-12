<?php

namespace App\Queries;

use App\Models\ReposicionInventario;
use App\Support\Busqueda;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Listado de entradas de inventario compartido por la web y la API. */
class ReposicionQuery
{
    /** Criterios de orden: clave => etiqueta (la pantalla y la validación leen estas claves). */
    public const ORDENES = ['recientes' => 'Más recientes', 'antiguas' => 'Más antiguas', 'mayor' => 'Mayor cantidad', 'menor' => 'Menor cantidad'];

    /** clave => [columna, dirección]. */
    public const ORDENES_SQL = ['recientes' => ['reposicionInventarioId', 'desc'], 'antiguas' => ['reposicionInventarioId', 'asc'], 'mayor' => ['cantidadRecibida', 'desc'], 'menor' => ['cantidadRecibida', 'asc']];

    public const PARAMETROS = ['q', 'estado', 'proveedor', 'fecha_desde', 'fecha_hasta', 'orden', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexReposicionRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return ReposicionInventario::query()
            ->with(['proveedor', 'libro', 'estado'])
            ->when($filtros['q'] ?? null, fn (Builder $query, string $texto) => Busqueda::aplicar($query, $texto, ['numeroEntrada', 'numeroDocumentoProveedor'], ['libro' => ['titulo', 'isbn'], 'proveedor' => ['razonSocial', 'codigo']]))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['proveedor'] ?? null, fn (Builder $q, $id) => $q->where('proveedorId', $id))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaRecepcion', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaRecepcion', '<=', $h))
            ->tap(fn (Builder $q) => Busqueda::ordenar($q, $filtros['orden'] ?? null, self::ORDENES_SQL, 'recientes'))
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }
}
