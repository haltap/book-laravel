<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tienda\CatalogoRequest;
use App\Models\Categoria;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Services\ComprasDigitales;
use App\Support\Busqueda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/** Catálogo público: se ve sin iniciar sesión. */
class TiendaController extends Controller
{
    /** Tamaño de página fijo (la cuadrícula admite 2, 3 y 4 columnas sin filas incompletas). */
    private const POR_PAGINA_FIJA = 12;

    public function __construct(private ComprasDigitales $digitales) {}

    public function index(CatalogoRequest $request): View
    {
        $filtros = $request->validated();
        // Los enlaces antiguos usaban disponibles=1.
        if (($filtros['disponibles'] ?? false) && empty($filtros['disponibilidad'])) {
            $filtros['disponibilidad'] = 'disponible';
        }
        unset($filtros['disponibles']);
        // Un año suelto de enlaces antiguos equivale al rango de ese mismo año.
        if (! empty($filtros['anio']) && empty($filtros['anio_desde']) && empty($filtros['anio_hasta'])) {
            $filtros['anio_desde'] = $filtros['anio_hasta'] = $filtros['anio'];
        }
        unset($filtros['anio']);

        $digitales = $this->digitales->de($request->user());
        $categorias = Categoria::whereHas('libros')->orderBy('nombre')->get(['categoriaId', 'nombre']);

        $libros = $this->consulta($filtros, $digitales)
            ->paginate((int) ($filtros['per_page'] ?? self::POR_PAGINA_FIJA))
            ->appends(array_filter(array_diff_key($filtros, ['page' => null]), fn ($v) => $v !== null && $v !== ''));

        // Insignia «Nuevo»: como máximo los cuatro últimos agregados en el mes.
        $nuevos = Libro::where('fechaCreacion', '>=', now()->subDays(30))
            ->orderByDesc('libroId')->limit(4)->pluck('libroId')->all();

        $comun = [
            'libros' => $libros,
            'nuevos' => $nuevos,
            'digitales' => $digitales,
            'filtros' => $filtros,
            'activos' => $this->activos($filtros, $request, $categorias),
        ];

        if ($request->ajax()) {
            return view('tienda._lista', $comun);
        }

        $esCliente = $request->user() && ! $request->user()->esAdmin();

        return view('tienda.index', $comun + [
            'categorias' => $categorias,
            'inicio' => $request->query() === [] ? $this->inicio($request, $digitales) : null,
            'ordenes' => CatalogoRequest::ORDENES,
            'formatos' => CatalogoRequest::FORMATOS,
            'disponibilidades' => $esCliente ? CatalogoRequest::DISPONIBILIDAD : Arr::except(CatalogoRequest::DISPONIBILIDAD, 'biblioteca'),
            // Extremos reales del catálogo: la barra nunca ofrece valores que no existen.
            'precioTope' => max(50, (int) (ceil((float) Libro::max('precioVenta') / 50) * 50)),
            'anioTope' => [
                (int) (Libro::whereNotNull('anioPublicacion')->min('anioPublicacion') ?: 1900),
                (int) (Libro::whereNotNull('anioPublicacion')->max('anioPublicacion') ?: date('Y')),
            ],
        ]);
    }

    /**
     * Datos de «Encuentre su próxima lectura»: la lectura a medias del cliente o la última obra
     * disponible, más tres obras recientes (una por saga, para no repetir tomos).
     *
     * @return array{destacado: ?Libro, licencia: ?LicenciaLectura, novedades: Collection}
     */
    private function inicio(Request $request, array $digitales): array
    {
        $licencia = LicenciaLectura::with(['libro.autores', 'libro.categoria', 'libro.formato'])
            ->whereIn('licenciaLecturaId', $digitales['propias']->values())
            ->where('porcentajeAvance', '>', 0)->where('porcentajeAvance', '<', 100)
            ->orderByDesc('fechaUltimoAcceso')->first();

        $recientes = Libro::with(['autores', 'categoria', 'formato'])
            ->whereNotNull('rutaPortada')
            ->where(fn (Builder $q) => $q->where('existenciasFisicas', '>', 0)
                ->orWhereHas('formato', fn (Builder $f) => $f->where('permiteDigital', true)))
            ->orderByDesc('libroId')->limit(80)->get()
            ->unique(fn (Libro $libro) => $libro->saga ?: $libro->titulo)->values();

        $destacado = $licencia?->libro ?? $recientes->first();

        return [
            'destacado' => $destacado,
            'licencia' => $licencia,
            'novedades' => $recientes->reject(fn (Libro $libro) => $libro->libroId === $destacado?->libroId)->take(3),
        ];
    }

    public function show(Request $request, int $libro): View
    {
        $libro = Libro::with(['formato', 'categoria', 'autores', 'etiquetas', 'edicionVinculada.formato'])->findOrFail($libro);
        $descendente = $request->query('orden') === 'final';

        return view('tienda.show', [
            'libro' => $libro,
            'digitales' => $this->digitales->de(auth()->user()),
            'tomos' => $this->tomos($libro, $descendente),
            'ordenTomos' => $descendente ? 'final' : 'inicio',
            'recomendados' => $this->recomendados($libro),
        ]);
    }

    /** Todos los tomos de la saga del libro (incluido él), o vacío si es obra única. */
    private function tomos(Libro $libro, bool $descendente): Collection
    {
        if (blank($libro->saga)) {
            return collect();
        }

        $tomos = Libro::with(['formato', 'autores'])->where('saga', $libro->saga)
            ->orderBy('numeroTomo', $descendente ? 'desc' : 'asc')->orderBy('titulo')->get();

        // Un tomo con edición impresa y digital sale una sola vez: en el formato que se está viendo.
        return $tomos->groupBy(fn (Libro $t) => $t->numeroTomo ?? "libro-{$t->libroId}")
            ->map(fn (Collection $g) => $g->firstWhere('libroId', $libro->libroId)
                ?? $g->firstWhere('formatoLibroId', $libro->formatoLibroId) ?? $g->first())
            ->values();
    }

    /** Hasta 6 libros distintos al actual: primero del mismo autor, luego de la categoría y, si faltan, los más recientes. */
    private function recomendados(Libro $libro, int $limite = 6): Collection
    {
        $con = ['formato', 'autores'];
        $autores = $libro->autores->pluck('autorId');
        $elegidos = collect();

        $consultas = [
            fn () => Libro::whereHas('autores', fn ($q) => $q->whereIn('autores.autorId', $autores)),
            fn () => Libro::where('categoriaId', $libro->categoriaId),
            fn () => Libro::query(),
        ];
        foreach ($consultas as $consulta) {
            if ($elegidos->count() >= $limite) {
                break;
            }
            $elegidos = $elegidos->concat(
                $consulta()->with($con)->where('libroId', '!=', $libro->libroId)->whereNotIn('libroId', $elegidos->pluck('libroId'))
                    ->when(filled($libro->saga), fn ($q) => $q->where(fn ($w) => $w->whereNull('saga')->orWhere('saga', '!=', $libro->saga)))
                    ->orderByDesc('libroId')->limit($limite - $elegidos->count())->get()
            );
        }

        return $elegidos;
    }

    /** Todos los filtros trabajan juntos (Y lógico) y conviven con el orden y la paginación. */
    private function consulta(array $f, array $digitales): Builder
    {
        $texto = $f['q'] ?? null;
        $agotado = fn (Builder $w) => $w->where('existenciasFisicas', 0)
            ->whereHas('formato', fn (Builder $x) => $x->where('permiteFisico', true));

        return Libro::query()
            ->with(['formato', 'categoria', 'autores'])
            // Título, saga/tomo, ISBN, editorial, autor, categoría y etiquetas: cada palabra en cualquiera.
            ->when($texto, fn (Builder $q, string $t) => Busqueda::aplicar($q, $t, ['titulo', 'isbn', 'editorial', 'saga'],
                ['autores' => ['nombreCompleto'], 'categoria' => ['nombre'], 'etiquetas' => ['nombre']]))
            ->when($f['categoria'] ?? null, fn (Builder $q, $id) => $q->where('categoriaId', $id))
            // Un libro híbrido aparece tanto en «Físico» como en «Digital».
            ->when($f['formato'] ?? null, fn (Builder $q, string $formato) => $q->whereHas('formato',
                fn (Builder $x) => $x->where($formato === 'FISICO' ? 'permiteFisico' : 'permiteDigital', true)))
            ->when($f['disponibilidad'] ?? null, fn (Builder $q, string $d) => match ($d) {
                // Disponible: digital, o físico con existencias.
                'disponible' => $q->where(fn (Builder $w) => $w->where('existenciasFisicas', '>', 0)
                    ->orWhereHas('formato', fn (Builder $x) => $x->where('permiteDigital', true))),
                'agotado' => $q->where($agotado),
                default => $q->whereIn('libroId', $digitales['propias']->keys()),
            })
            ->when($f['precio_min'] ?? null, fn (Builder $q, $v) => $q->where('precioVenta', '>=', $v))
            ->when($f['precio_max'] ?? null, fn (Builder $q, $v) => $q->where('precioVenta', '<=', $v))
            ->when($f['anio_desde'] ?? null, fn (Builder $q, $v) => $q->where('anioPublicacion', '>=', $v))
            ->when($f['anio_hasta'] ?? null, fn (Builder $q, $v) => $q->where('anioPublicacion', '<=', $v))
            ->tap(fn (Builder $q) => match ($f['orden'] ?? 'titulo') {
                'menor' => $q->orderBy('precioVenta'),
                'mayor' => $q->orderByDesc('precioVenta'),
                'recientes' => $q->orderByDesc('libroId'),
                'relevancia' => $texto
                    ? $q->orderByRaw('CASE WHEN titulo LIKE ? THEN 0 WHEN titulo LIKE ? THEN 1 ELSE 2 END', ["{$texto}%", "%{$texto}%"])->orderByRaw('COALESCE(saga, titulo)')->orderBy('numeroTomo')->orderBy('titulo')
                    : $q->orderByRaw('COALESCE(saga, titulo)')->orderBy('numeroTomo')->orderBy('titulo'),
                default => $q->orderByRaw('COALESCE(saga, titulo)')->orderBy('numeroTomo')->orderBy('titulo'), // los tomos de una saga salen en su orden (1, 2, … 10)
            })
            ->orderBy('libroId');
    }

    /**
     * Filtros en uso como etiquetas; cada una lleva el enlace que la quita
     * sin perder los demás parámetros.
     *
     * @return array<int, array{etiqueta: string, quitar: string}>
     */
    private function activos(array $f, Request $request, $categorias): array
    {
        $base = Arr::except($request->query(), ['page', 'disponibles']);
        $enlace = fn (array $claves) => route('tienda.index', Arr::except($base, $claves));
        $activos = [];

        if (($f['q'] ?? '') !== '') {
            $activos[] = ['etiqueta' => "Búsqueda: «{$f['q']}»", 'quitar' => $enlace(['q'])];
        }
        if (! empty($f['categoria'])) {
            $activos[] = ['etiqueta' => 'Categoría: '.$categorias->firstWhere('categoriaId', (int) $f['categoria'])?->nombre, 'quitar' => $enlace(['categoria'])];
        }
        if (! empty($f['formato'])) {
            $activos[] = ['etiqueta' => 'Formato: '.CatalogoRequest::FORMATOS[$f['formato']], 'quitar' => $enlace(['formato'])];
        }
        if (! empty($f['disponibilidad'])) {
            $activos[] = ['etiqueta' => CatalogoRequest::DISPONIBILIDAD[$f['disponibilidad']], 'quitar' => $enlace(['disponibilidad'])];
        }
        $min = $f['precio_min'] ?? null;
        $max = $f['precio_max'] ?? null;
        if ($min !== null || $max !== null) {
            $rango = match (true) {
                $min !== null && $max !== null => "L {$min} a L {$max}",
                $min !== null => "desde L {$min}",
                default => "hasta L {$max}",
            };
            $activos[] = ['etiqueta' => "Precio: {$rango}", 'quitar' => $enlace(['precio_min', 'precio_max'])];
        }
        $desde = $f['anio_desde'] ?? null;
        $hasta = $f['anio_hasta'] ?? null;
        if ($desde || $hasta) {
            $rango = match (true) {
                $desde && $hasta && $desde == $hasta => "{$desde}",
                $desde && $hasta => "{$desde} a {$hasta}",
                (bool) $desde => "desde {$desde}",
                default => "hasta {$hasta}",
            };
            $activos[] = ['etiqueta' => "Año: {$rango}", 'quitar' => $enlace(['anio_desde', 'anio_hasta', 'anio'])];
        }
        if (! empty($f['orden']) && $f['orden'] !== 'titulo') {
            $activos[] = ['etiqueta' => 'Orden: '.CatalogoRequest::ORDENES[$f['orden']], 'quitar' => $enlace(['orden'])];
        }

        return $activos;
    }
}
