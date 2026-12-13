<?php

namespace App\Queries;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\DetalleFactura;
use App\Models\LicenciaLectura;
use App\Support\Busqueda;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Listado de licencias de lectura compartido por la web y la API. */
class LicenciaQuery
{
    /** Criterios de orden: clave => etiqueta (la pantalla y la validación leen estas claves). */
    public const ORDENES = ['recientes' => 'Más recientes', 'antiguas' => 'Más antiguas', 'mayor' => 'Mayor avance', 'menor' => 'Menor avance'];

    /** clave => [columna, dirección]. */
    public const ORDENES_SQL = ['recientes' => ['licenciaLecturaId', 'desc'], 'antiguas' => ['licenciaLecturaId', 'asc'], 'mayor' => ['porcentajeAvance', 'desc'], 'menor' => ['porcentajeAvance', 'asc']];

    public const PARAMETROS = ['q', 'estado', 'etapa', 'fecha_desde', 'fecha_hasta', 'orden', 'per_page'];

    /** @param  array<string, mixed>  $filtros  datos validados por IndexLicenciaRequest */
    public function paginar(array $filtros): LengthAwarePaginator
    {
        return LicenciaLectura::query()
            ->with(['cliente.usuario', 'libro', 'factura', 'estado'])
            ->when($filtros['q'] ?? null, fn (Builder $query, string $texto) => Busqueda::aplicar($query, $texto, ['codigoLicencia'], ['libro' => ['titulo', 'isbn'], 'cliente' => ['nombreCompleto', 'codigo', 'correo'], 'factura' => ['numeroFactura']]))
            ->when($filtros['estado'] ?? null, fn (Builder $q, string $c) => $q->whereHas('estado', fn (Builder $e) => $e->where('codigo', $c)))
            ->when($filtros['etapa'] ?? null, fn (Builder $q, string $etapa) => match ($etapa) {
                LicenciaLectura::SIN_INICIAR => $q->where('porcentajeAvance', '<=', 0),
                LicenciaLectura::TERMINADO => $q->where('porcentajeAvance', '>=', 100),
                default => $q->where('porcentajeAvance', '>', 0)->where('porcentajeAvance', '<', 100),
            })
            ->when($filtros['fecha_desde'] ?? null, fn (Builder $q, string $d) => $q->whereDate('fechaActivacion', '>=', $d))
            ->when($filtros['fecha_hasta'] ?? null, fn (Builder $q, string $h) => $q->whereDate('fechaActivacion', '<=', $h))
            ->tap(fn (Builder $q) => Busqueda::ordenar($q, $filtros['orden'] ?? null, self::ORDENES_SQL, 'recientes'))
            ->paginate((int) ($filtros['per_page'] ?? 15))
            ->appends(array_filter(
                array_intersect_key($filtros, array_flip(self::PARAMETROS)),
                fn ($v) => $v !== null && $v !== ''
            ));
    }

    /**
     * Líneas digitales de facturas pagadas cuyo cliente no tiene licencia activa
     * de ese libro: lo que se puede otorgar desde «Nueva licencia».
     *
     * @return Collection<int, DetalleFactura>
     */
    public function comprasSinLicencia(): Collection
    {
        $activas = LicenciaLectura::where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->get(['clienteId', 'libroId'])
            ->map(fn ($l) => $l->clienteId.'-'.$l->libroId)->flip();

        return DetalleFactura::with(['factura.orden.cliente', 'libro'])
            ->whereHas('modalidad', fn (Builder $m) => $m->where('codigo', ModalidadLibro::DIGITAL))
            ->whereHas('factura', fn (Builder $f) => $f->where('estadoFacturaId', EstadoFactura::idDe(EstadoFactura::PAGADA)))
            ->orderByDesc('facturaId')
            ->get()
            ->reject(fn (DetalleFactura $d) => $activas->has($d->factura->orden->clienteId.'-'.$d->libroId))
            ->unique(fn (DetalleFactura $d) => $d->factura->orden->clienteId.'-'.$d->libroId)
            ->values();
    }
}
