<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\DetalleFactura;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\SeguimientoLibro;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * Reportes del administrador. Solo cuentan las facturas pagadas; las cifras salen de las líneas
 * de factura (sin ISV) y de las licencias de lectura. Los datos son de lectura: no escribe nada.
 */
class ReporteVentas
{
    public const FORMATOS = ['TODOS' => 'Todos los formatos', 'FISICO' => 'Solo físico', 'DIGITAL' => 'Solo digital'];

    /** Máximo de meses que se grafican (evita ejes ilegibles). */
    private const MAX_MESES = 24;

    /**
     * @param  array{desde?: ?string, hasta?: ?string, formato?: ?string, categoria?: ?int|?string}  $filtros
     * @return array<string, mixed>
     */
    public function generar(array $filtros): array
    {
        $hasta = CarbonImmutable::parse($filtros['hasta'] ?? now())->endOfDay();
        $desde = CarbonImmutable::parse($filtros['desde'] ?? now()->subMonths(5)->startOfMonth())->startOfDay();
        $formato = array_key_exists($filtros['formato'] ?? '', self::FORMATOS) ? $filtros['formato'] : 'TODOS';
        $categoria = filled($filtros['categoria'] ?? null) ? (int) $filtros['categoria'] : null;

        $lineas = $this->lineas($desde, $hasta, $formato, $categoria);
        $licencias = $this->licencias($desde, $hasta, $categoria);

        return [
            'filtros' => ['desde' => $desde->toDateString(), 'hasta' => $hasta->toDateString(), 'formato' => $formato, 'categoria' => $categoria],
            'totales' => $this->totales($lineas),
            'meses' => $this->porMes($lineas, $desde, $hasta),
            'categorias' => $this->porCategoria($lineas),
            'libros' => $this->porLibro($lineas),
            'autoresVendidos' => $this->autoresVendidos($lineas),
            'autoresLeidos' => $this->autoresLeidos($licencias),
            'lectura' => $this->tasaLectura($licencias),
            'inventario' => $this->inventario($categoria),
            'esperados' => $this->masEsperados($categoria),
        ];
    }

    /** @return Collection<int, DetalleFactura> */
    private function lineas(CarbonImmutable $desde, CarbonImmutable $hasta, string $formato, ?int $categoria): Collection
    {
        return DetalleFactura::with(['modalidad:modalidadLibroId,codigo', 'factura:facturaId,fechaEmision', 'libro' => fn ($q) => $q->withTrashed()->with(['categoria:categoriaId,nombre', 'autores:autorId,nombreCompleto'])])
            ->whereHas('factura', fn ($q) => $q->whereBetween('fechaEmision', [$desde, $hasta])
                ->whereHas('estado', fn ($e) => $e->where('codigo', EstadoFactura::PAGADA)))
            ->when($formato !== 'TODOS', fn ($q) => $q->whereHas('modalidad', fn ($m) => $formato === 'DIGITAL'
                ? $m->where('codigo', ModalidadLibro::DIGITAL)
                : $m->where('codigo', '!=', ModalidadLibro::DIGITAL)))
            ->when($categoria, fn ($q) => $q->whereHas('libro', fn ($l) => $l->withTrashed()->where('categoriaId', $categoria)))
            ->get();
    }

    private function esDigital(DetalleFactura $linea): bool
    {
        return $linea->modalidad->codigo === ModalidadLibro::DIGITAL;
    }

    /** @param Collection<int, DetalleFactura> $lineas */
    private function totales(Collection $lineas): array
    {
        return [
            'ingresos' => round((float) $lineas->sum('subtotalLinea'), 2),
            'unidades' => (int) $lineas->sum('cantidad'),
            'facturas' => $lineas->pluck('facturaId')->unique()->count(),
            'fisico' => round((float) $lineas->reject(fn ($l) => $this->esDigital($l))->sum('subtotalLinea'), 2),
            'digital' => round((float) $lineas->filter(fn ($l) => $this->esDigital($l))->sum('subtotalLinea'), 2),
        ];
    }

    /** @param Collection<int, DetalleFactura> $lineas */
    private function porMes(Collection $lineas, CarbonImmutable $desde, CarbonImmutable $hasta): Collection
    {
        $inicio = $desde->startOfMonth();
        $n = min(self::MAX_MESES, (int) $inicio->diffInMonths($hasta->startOfMonth()) + 1);
        $inicio = $hasta->startOfMonth()->subMonths($n - 1);

        $meses = collect(range(0, $n - 1))->mapWithKeys(fn (int $i) => [
            $inicio->addMonths($i)->format('Y-m') => [
                'etiqueta' => $inicio->addMonths($i)->locale('es')->isoFormat('MMM YY'),
                'fisico' => 0.0, 'digital' => 0.0, 'unidadesFisico' => 0, 'unidadesDigital' => 0,
            ],
        ]);

        foreach ($lineas as $linea) {
            $clave = $linea->factura->fechaEmision->format('Y-m');
            if (! $meses->has($clave)) {
                continue;
            }
            $tipo = $this->esDigital($linea) ? 'Digital' : 'Fisico';
            $fila = $meses[$clave];
            $fila[strtolower($tipo)] += (float) $linea->subtotalLinea;
            $fila['unidades'.$tipo] += (int) $linea->cantidad;
            $meses[$clave] = $fila;
        }

        return $meses->values()->map(fn ($m) => $m + ['total' => round($m['fisico'] + $m['digital'], 2)]);
    }

    /** @param Collection<int, DetalleFactura> $lineas */
    private function porCategoria(Collection $lineas): Collection
    {
        return $lineas->groupBy(fn ($l) => $l->libro?->categoria?->nombre ?? 'Sin categoría')
            ->map(fn ($g, $nombre) => ['nombre' => $nombre, 'unidades' => (int) $g->sum('cantidad'), 'ingresos' => round((float) $g->sum('subtotalLinea'), 2)])
            ->sortByDesc('unidades')->values();
    }

    /** @param Collection<int, DetalleFactura> $lineas */
    private function porLibro(Collection $lineas): Collection
    {
        return $lineas->groupBy('libroId')->map(function (Collection $g) {
            $libro = $g->first()->libro;
            $fisico = $g->reject(fn ($l) => $this->esDigital($l))->sum('cantidad');
            $digital = $g->filter(fn ($l) => $this->esDigital($l))->sum('cantidad');

            return [
                'titulo' => $g->first()->tituloLibro,
                'formato' => $libro?->formato?->nombre ?? ($digital && $fisico ? 'Híbrido' : ($digital ? 'Digital' : 'Físico')),
                'unidades' => (int) ($fisico + $digital),
                'fisico' => (int) $fisico,
                'digital' => (int) $digital,
                'ingresos' => round((float) $g->sum('subtotalLinea'), 2),
                'existencias' => $libro && $libro->formato?->permiteFisico ? $libro->existenciasFisicas : null,
            ];
        })->sortByDesc('unidades')->take(10)->values();
    }

    /** @param Collection<int, DetalleFactura> $lineas */
    private function autoresVendidos(Collection $lineas): Collection
    {
        $autores = [];
        foreach ($lineas as $linea) {
            foreach ($linea->libro?->autores ?? [] as $autor) {
                $a = &$autores[$autor->autorId];
                $a['nombre'] = $autor->nombreCompleto;
                $a['unidades'] = ($a['unidades'] ?? 0) + (int) $linea->cantidad;
                $a['ingresos'] = ($a['ingresos'] ?? 0) + (float) $linea->subtotalLinea;
                unset($a);
            }
        }

        return collect($autores)->sortByDesc('unidades')->take(8)->values()
            ->map(fn ($a) => $a + ['ingresos' => round($a['ingresos'], 2)]);
    }

    /** @return Collection<int, LicenciaLectura> */
    private function licencias(CarbonImmutable $desde, CarbonImmutable $hasta, ?int $categoria): Collection
    {
        return LicenciaLectura::with(['libro' => fn ($q) => $q->withTrashed()->with('autores:autorId,nombreCompleto')])
            ->whereHas('estado', fn ($q) => $q->where('codigo', EstadoLicencia::ACTIVA))
            ->whereBetween('fechaActivacion', [$desde, $hasta])
            ->when($categoria, fn ($q) => $q->whereHas('libro', fn ($l) => $l->withTrashed()->where('categoriaId', $categoria)))
            ->get();
    }

    /** @param Collection<int, LicenciaLectura> $licencias */
    private function autoresLeidos(Collection $licencias): Collection
    {
        $autores = [];
        foreach ($licencias as $licencia) {
            foreach ($licencia->libro?->autores ?? [] as $autor) {
                $a = &$autores[$autor->autorId];
                $a['nombre'] = $autor->nombreCompleto;
                $a['licencias'] = ($a['licencias'] ?? 0) + 1;
                $a['suma'] = ($a['suma'] ?? 0) + (float) $licencia->porcentajeAvance;
                $a['terminados'] = ($a['terminados'] ?? 0) + ((float) $licencia->porcentajeAvance >= 100 ? 1 : 0);
                unset($a);
            }
        }

        return collect($autores)->map(fn ($a) => [
            'nombre' => $a['nombre'], 'licencias' => $a['licencias'], 'terminados' => $a['terminados'],
            'avance' => round($a['suma'] / $a['licencias'], 1),
        ])->sortByDesc(fn ($a) => [$a['avance'], $a['licencias']])->take(8)->values();
    }

    /** @param Collection<int, LicenciaLectura> $licencias */
    private function tasaLectura(Collection $licencias): array
    {
        $sin = $licencias->filter(fn ($l) => (float) $l->porcentajeAvance <= 0)->count();
        $fin = $licencias->filter(fn ($l) => (float) $l->porcentajeAvance >= 100)->count();

        return ['total' => $licencias->count(), 'sinIniciar' => $sin, 'terminados' => $fin, 'enProgreso' => $licencias->count() - $sin - $fin];
    }

    private function inventario(?int $categoria): array
    {
        $fisicos = Libro::with('categoria:categoriaId,nombre')
            ->whereHas('formato', fn ($q) => $q->where('permiteFisico', true))
            ->when($categoria, fn ($q) => $q->where('categoriaId', $categoria))
            ->where('existenciasFisicas', '<=', Libro::POCAS_UNIDADES)
            ->orderBy('existenciasFisicas')->orderBy('titulo')->get();

        return [
            'agotados' => $fisicos->where('existenciasFisicas', 0)->values(),
            'bajos' => $fisicos->where('existenciasFisicas', '>', 0)->values(),
        ];
    }

    private function masEsperados(?int $categoria): Collection
    {
        return SeguimientoLibro::with('libro:libroId,titulo,existenciasFisicas')
            ->whereHas('tipo', fn ($q) => $q->where('codigo', TipoSeguimiento::EN_ESPERA))
            ->whereHas('estadoNotificacion', fn ($q) => $q->where('codigo', EstadoNotificacion::PENDIENTE))
            ->when($categoria, fn ($q) => $q->whereHas('libro', fn ($l) => $l->where('categoriaId', $categoria)))
            ->get()->groupBy('libroId')
            ->map(fn ($g) => ['titulo' => $g->first()->libro?->titulo ?? '—', 'esperan' => $g->count(), 'existencias' => $g->first()->libro?->existenciasFisicas])
            ->sortByDesc('esperan')->take(5)->values();
    }
}
