<?php

namespace App\Queries;

use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Libro;
use App\Models\ReposicionInventario;
use App\Models\SeguimientoLibro;
use App\Support\Busqueda;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Listado de favoritos y lista de deseados compartido por la web y la API. */
class SeguimientoQuery
{
    /** Criterios de orden: clave => etiqueta (la pantalla y la validación leen estas claves). */
    public const ORDENES = ['recientes' => 'Más recientes', 'antiguas' => 'Más antiguas'];

    /** clave => [columna, dirección]. */
    public const ORDENES_SQL = ['recientes' => ['seguimientoLibroId', 'desc'], 'antiguas' => ['seguimientoLibroId', 'asc']];

    public const PARAMETROS = ['q', 'tipo', 'estado', 'fecha_desde', 'fecha_hasta', 'orden', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexSeguimientoRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return SeguimientoLibro::query()
            ->with(['cliente.usuario', 'libro', 'tipo', 'estadoNotificacion'])
            ->when($filtros['q'] ?? null, fn (Builder $query, string $texto) => Busqueda::aplicar($query, $texto, ['codigoSolicitud'], ['libro' => ['titulo', 'isbn'], 'cliente' => ['nombreCompleto', 'codigo', 'correo']]))
            ->when($filtros['tipo'] ?? null, fn (Builder $q, string $c) => $q->whereHas('tipo', fn (Builder $t) => $t->where('codigo', $c)))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estadoNotificacion', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaRegistro', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaRegistro', '<=', $h))
            ->tap(fn (Builder $q) => Busqueda::ordenar($q, $filtros['orden'] ?? null, self::ORDENES_SQL, 'recientes'))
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

    /**
     * Ranking de demanda de la lista de deseados: por libro, clientes PENDIENTES y NOTIFICADOS, la
     * solicitud más antigua y si ya hay una entrada de reposición en borrador.
     *
     * @return Collection<int, array{libro: Libro, pendientes: int, notificados: int, masAntigua: Carbon, reposicionId: ?int}>
     */
    public function rankingEspera(int $limite = 5): Collection
    {
        $pendiente = EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE);
        $notificado = EstadoNotificacion::idDe(EstadoNotificacion::NOTIFICADO);

        $filas = SeguimientoLibro::query()
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))
            ->whereIn('estadoNotificacionId', [$pendiente, $notificado])
            ->select('libroId')
            ->selectRaw('SUM(CASE WHEN estadoNotificacionId = ? THEN 1 ELSE 0 END) AS pendientes', [$pendiente])
            ->selectRaw('SUM(CASE WHEN estadoNotificacionId = ? THEN 1 ELSE 0 END) AS notificados', [$notificado])
            ->selectRaw('MIN(fechaRegistro) AS masAntigua')
            ->groupBy('libroId')
            ->orderByDesc('pendientes')->orderByDesc('notificados')->orderBy('masAntigua')
            ->limit($limite)
            ->get();

        $libros = Libro::with('formato')->whereIn('libroId', $filas->pluck('libroId'))->get()->keyBy('libroId');
        $borradores = ReposicionInventario::query()
            ->whereIn('libroId', $filas->pluck('libroId'))
            ->where('estadoReposicionId', EstadoReposicion::idDe(EstadoReposicion::BORRADOR))
            ->orderBy('reposicionInventarioId')
            ->pluck('reposicionInventarioId', 'libroId');

        return $filas->filter(fn ($f) => $libros->has($f->libroId))->map(fn ($f) => [
            'libro' => $libros[$f->libroId],
            'pendientes' => (int) $f->pendientes,
            'notificados' => (int) $f->notificados,
            'masAntigua' => Carbon::parse($f->masAntigua),
            'reposicionId' => $borradores->get($f->libroId),
        ])->values();
    }

    /**
     * Libros con más favoritos acumulados.
     *
     * @return Collection<int, array{libro: Libro, favoritos: int}>
     */
    public function masFavoritos(int $limite = 5): Collection
    {
        $filas = SeguimientoLibro::query()
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::FAVORITO))
            ->select('libroId', DB::raw('COUNT(*) AS favoritos'))
            ->groupBy('libroId')->orderByDesc('favoritos')->limit($limite)->get();
        $libros = Libro::whereIn('libroId', $filas->pluck('libroId'))->get()->keyBy('libroId');

        return $filas->filter(fn ($f) => $libros->has($f->libroId))
            ->map(fn ($f) => ['libro' => $libros[$f->libroId], 'favoritos' => (int) $f->favoritos])->values();
    }

    /** Cifras clave del módulo para el panel superior. */
    public function indicadores(): array
    {
        $espera = TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA);
        $pendiente = EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE);
        $librosAgotadosEsperados = Libro::query()
            ->whereHas('formato', fn (Builder $f) => $f->where('permiteFisico', true))
            ->where('existenciasFisicas', 0)
            ->whereHas('seguimientos', fn (Builder $q) => $q->where('tipoSeguimientoId', $espera)->where('estadoNotificacionId', $pendiente))
            ->pluck('libroId');
        $conBorrador = ReposicionInventario::whereIn('libroId', $librosAgotadosEsperados)
            ->where('estadoReposicionId', EstadoReposicion::idDe(EstadoReposicion::BORRADOR))->distinct()->pluck('libroId');

        return [
            'solicitudes' => SeguimientoLibro::count(),
            'esperando' => SeguimientoLibro::where('tipoSeguimientoId', $espera)->where('estadoNotificacionId', $pendiente)->count(),
            'favoritos' => SeguimientoLibro::where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::FAVORITO))->count(),
            'agotadosEsperados' => $librosAgotadosEsperados->count(),
            'sinReposicion' => $librosAgotadosEsperados->count() - $conBorrador->count(),
        ];
    }
}
