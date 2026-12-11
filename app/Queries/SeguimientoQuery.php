<?php

namespace App\Queries;

use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Listado de favoritos y lista de espera compartido por la web y la API. */
class SeguimientoQuery
{
    public const PARAMETROS = ['q', 'tipo', 'estado', 'fecha_desde', 'fecha_hasta', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexSeguimientoRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return SeguimientoLibro::query()
            ->with(['cliente', 'libro', 'tipo', 'estadoNotificacion'])
            ->when($filtros['q'] ?? null, function (Builder $query, string $texto) {
                $query->where(function (Builder $q) use ($texto) {
                    $q->where('codigoSolicitud', 'like', "%{$texto}%")
                        ->orWhereHas('libro', fn (Builder $l) => $l->where('titulo', 'like', "%{$texto}%")->orWhere('isbn', 'like', "%{$texto}%"))
                        ->orWhereHas('cliente', fn (Builder $c) => $c->where('nombreCompleto', 'like', "%{$texto}%")
                            ->orWhere('codigo', 'like', "%{$texto}%")->orWhere('correo', 'like', "%{$texto}%"));
                });
            })
            ->when($filtros['tipo'] ?? null, fn (Builder $q, string $c) => $q->whereHas('tipo', fn (Builder $t) => $t->where('codigo', $c)))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estadoNotificacion', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaRegistro', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaRegistro', '<=', $h))
            ->orderByDesc('seguimientoLibroId')
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }

    /**
     * Libros agotados con más clientes esperando (resumen del listado).
     *
     * @return Collection<int, Libro>
     */
    public function masEsperados(int $limite = 4): Collection
    {
        $pendiente = fn (Builder $q) => $q
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))
            ->where('estadoNotificacionId', EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE));

        return Libro::query()
            ->whereHas('seguimientos', $pendiente)
            ->withCount(['seguimientos as enEspera' => $pendiente])
            ->orderByDesc('enEspera')->orderBy('titulo')
            ->limit($limite)
            ->get(['libroId', 'titulo', 'existenciasFisicas']);
    }
}
