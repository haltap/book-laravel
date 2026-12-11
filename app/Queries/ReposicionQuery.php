<?php

namespace App\Queries;

use App\Models\ReposicionInventario;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Listado de entradas de inventario compartido por la web y la API. */
class ReposicionQuery
{
    public const PARAMETROS = ['q', 'estado', 'proveedor', 'fecha_desde', 'fecha_hasta', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexReposicionRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return ReposicionInventario::query()
            ->with(['proveedor', 'libro', 'estado'])
            ->when($filtros['q'] ?? null, function (Builder $query, string $texto) {
                $query->where(function (Builder $q) use ($texto) {
                    $q->where('numeroEntrada', 'like', "%{$texto}%")
                        ->orWhere('numeroDocumentoProveedor', 'like', "%{$texto}%")
                        ->orWhereHas('libro', fn (Builder $l) => $l->where('titulo', 'like', "%{$texto}%")->orWhere('isbn', 'like', "%{$texto}%"))
                        ->orWhereHas('proveedor', fn (Builder $p) => $p->where('razonSocial', 'like', "%{$texto}%"));
                });
            })
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['proveedor'] ?? null, fn (Builder $q, $id) => $q->where('proveedorId', $id))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaRecepcion', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaRecepcion', '<=', $h))
            ->orderByDesc('reposicionInventarioId')
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }
}
