<?php

namespace App\Http\Controllers\Web;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use App\Support\ResumenNavegacion;
use App\Models\Catalogos\EstadoNotificacion;
use App\Http\Controllers\Controller;
use App\Http\Requests\Licencia\AvanceLicenciaRequest;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\OrdenVenta;
use App\Models\SeguimientoLibro;
use App\Services\CarritoService;
use App\Services\ComprasDigitales;
use App\Services\LicenciaService;
use App\Services\SeguimientoService;
use App\Support\Busqueda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Estantería del cliente: sus libros digitales, facturas y libros guardados.
 * Cada consulta se limita a su ficha; lo ajeno responde 404.
 */
class EstanteriaController extends Controller
{
    public function __construct(
        private CarritoService $cuentas,
        private LicenciaService $licencias,
        private SeguimientoService $seguimientos,
        private ComprasDigitales $digitales,
    ) {}

    public function index(Request $request): View
    {
        $clienteId = $this->cliente($request)->clienteId;

        $enviados = array_map(EstadoOrden::idDe(...), [EstadoOrden::CONFIRMADA, EstadoOrden::FACTURADA, EstadoOrden::ENVIADA, EstadoOrden::ENTREGADA]);
        $fisica = ModalidadLibro::idDe(ModalidadLibro::FISICA);
        $fisicos = OrdenVenta::with(['estado', 'detalles' => fn ($d) => $d->where('modalidadLibroId', $fisica), 'detalles.libro'])
            ->where('clienteId', $clienteId)->whereIn('estadoOrdenId', $enviados)
            ->whereHas('detalles', fn ($d) => $d->where('modalidadLibroId', $fisica))
            ->orderByDesc('ordenVentaId')->get();

        return view('estanteria.index', [
            'fisicos' => $fisicos,
            'libros' => LicenciaLectura::with(['libro', 'estado', 'factura.estado'])
                ->where('clienteId', $clienteId)->orderByDesc('licenciaLecturaId')->get(),
            'facturas' => Factura::with('estado')
                ->whereHas('orden', fn ($q) => $q->where('clienteId', $clienteId))
                ->orderByDesc('facturaId')->get(),
            'guardados' => SeguimientoLibro::with(['libro.formato', 'tipo', 'estadoNotificacion'])
                ->where('clienteId', $clienteId)->whereHas('libro')->orderByDesc('seguimientoLibroId')->get(),
        ]);
    }

    /** Biblioteca digital: lo que ya puede leer y lo que espera pago. */
    public function biblioteca(Request $request): View
    {
        $clienteId = $this->cliente($request)->clienteId;
        $propias = $this->digitales->propias($clienteId);

        $request->merge(['q' => Busqueda::normalizar($request->query('q'))]);
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'estado' => ['nullable', 'in:nuevo,leyendo,terminado'],
            'orden' => ['nullable', 'in:reciente,titulo,avance,saga'],
            'saga' => ['nullable', 'string', 'max:120'],
        ]);
        $texto = $f['q'] ?? null;

        $licencias = LicenciaLectura::with(['libro.autores', 'libro.categoria'])
            ->whereIn('licenciaLecturaId', $propias->values())
            ->when($texto, fn ($q, string $t) => $q->whereHas('libro', fn ($l) => Busqueda::aplicar($l, $t, ['titulo', 'saga'],
                ['autores' => ['nombreCompleto'], 'categoria' => ['nombre']])))
            ->when($f['saga'] ?? null, fn ($q, string $saga) => $q->whereHas('libro', fn ($l) => $l->where('saga', $saga)))
            ->when($f['estado'] ?? null, fn ($q, string $e) => match ($e) {
                'nuevo' => $q->where('porcentajeAvance', '<=', 0),
                'leyendo' => $q->where('porcentajeAvance', '>', 0)->where('porcentajeAvance', '<', 100),
                default => $q->where('porcentajeAvance', '>=', 100),
            })
            ->tap(fn ($q) => match ($f['orden'] ?? 'reciente') {
                'titulo' => $q->orderBy(Libro::withTrashed()->select('titulo')->whereColumn('libros.libroId', 'licenciasLectura.libroId')),
                'avance' => $q->orderByDesc('porcentajeAvance'),
                'saga' => $q->orderBy(Libro::withTrashed()->select('saga')->whereColumn('libros.libroId', 'licenciasLectura.libroId'))
                    ->orderBy(Libro::withTrashed()->select('numeroTomo')->whereColumn('libros.libroId', 'licenciasLectura.libroId')),
                default => $q->orderByDesc('fechaUltimoAcceso'),
            })
            ->orderByDesc('licenciaLecturaId')->get();

        return view('estanteria.biblioteca', [
            'licencias' => $licencias,
            'total' => $propias->count(),
            'sagas' => Libro::withTrashed()->whereIn('libroId', $propias->keys())->whereNotNull('saga')->distinct()->orderBy('saga')->pluck('saga'),
            'filtros' => $f,
            'enCurso' => $this->digitales->enCurso($clienteId),
        ]);
    }

    /** Ficha del título digital, con sus capítulos o páginas. */
    public function titulo(Request $request, int $licencia): View
    {
        $registro = $this->licenciaPropia($request, $licencia);
        abort_unless($this->licencias->puedeLeer($registro), 403, 'La licencia no permite leer este libro.');
        $registro->libro->load(['autores', 'categoria', 'formato']);

        return view('estanteria.titulo', ['licencia' => $registro, 'hayArchivo' => $this->hayArchivo($registro)]);
    }

    public function leer(Request $request, int $licencia): View
    {
        $this->licenciaPropia($request, $licencia);
        $registro = $this->licencias->registrarAcceso($licencia);

        return view('estanteria.leer', [
            'licencia' => $registro,
            'hayArchivo' => $this->hayArchivo($registro),
        ]);
    }

    public function archivo(Request $request, int $licencia): BinaryFileResponse
    {
        $registro = $this->licenciaPropia($request, $licencia);
        abort_unless($this->licencias->puedeLeer($registro), 403, 'La licencia no permite leer este libro.');
        $ruta = $registro->libro->rutaArchivoDigital;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        // response()->file admite peticiones por rangos: importa en libros pesados.
        return response()->file(Storage::disk('local')->path($ruta), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($ruta).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public function avance(AvanceLicenciaRequest $request, int $licencia): RedirectResponse|Response
    {
        abort_unless($this->licencias->puedeLeer($this->licenciaPropia($request, $licencia)), 403, 'La licencia no permite leer este libro.');
        $this->licencias->actualizarAvance($licencia, $request->validated());
        if ($request->expectsJson()) {
            return response()->noContent(); // el lector guarda solo, sin recargar
        }

        return redirect()->route('estanteria.leer', $licencia)->with('status', 'Avance guardado.');
    }

    public function factura(Request $request, int $factura): View
    {
        $clienteId = $this->cliente($request)->clienteId;

        return view('estanteria.factura', [
            'factura' => Factura::with(['orden', 'estado', 'metodoPago', 'detalles.modalidad', 'detalles.libro.autores'])
                ->whereHas('orden', fn ($q) => $q->where('clienteId', $clienteId))
                ->findOrFail($factura),
        ]);
    }

    /** Marca o desmarca un libro como favorito o deseado. */
    public function guardar(Request $request): RedirectResponse|JsonResponse
    {
        $datos = $request->validate([
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'tipo' => ['required', Rule::in([TipoSeguimiento::FAVORITO, TipoSeguimiento::EN_ESPERA])],
        ]);
        $clienteId = $this->cliente($request)->clienteId;
        $favorito = $datos['tipo'] === TipoSeguimiento::FAVORITO;
        $actual = SeguimientoLibro::with('estadoNotificacion')->where('clienteId', $clienteId)->where('libroId', $datos['libroId'])
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe($datos['tipo']))->first();
        // Un deseado ya avisado se vuelve a activar en lugar de quitarse.
        $quitar = $actual && ($favorito || $actual->estadoNotificacion->codigo === EstadoNotificacion::PENDIENTE);

        // Juntas: si el alta se rechaza, lo anterior no se pierde.
        DB::transaction(function () use ($actual, $quitar, $datos, $clienteId) {
            if ($actual) {
                $this->seguimientos->eliminar($actual->seguimientoLibroId);
            }
            if (! $quitar) {
                $this->seguimientos->crear($datos + ['clienteId' => $clienteId]);
            }
        });

        $mensaje = match (true) {
            $quitar => $favorito ? 'Se quitó de sus favoritos.' : 'Se quitó de su lista de deseados.',
            $favorito => 'Guardado en sus favoritos.',
            default => 'Está en su lista de deseados: le avisaremos por correo cuando vuelva a haber existencias.',
        };

        if ($request->expectsJson()) {
            $resumen = ResumenNavegacion::de($request->user()->fresh());

            return response()->json(['guardado' => ! $quitar, 'mensaje' => $mensaje,
                'favoritos' => $resumen['favoritos'], 'deseados' => $resumen['deseados']]);
        }

        return redirect()->route('tienda.show', $datos['libroId'])->with('status', $mensaje);
    }

    public function quitar(Request $request, int $guardado): RedirectResponse
    {
        SeguimientoLibro::where('clienteId', $this->cliente($request)->clienteId)->findOrFail($guardado);
        $this->seguimientos->eliminar($guardado);

        return redirect()->route('estanteria.index')->with('status', 'Se quitó de su estantería.');
    }

    private function hayArchivo(LicenciaLectura $licencia): bool
    {
        $ruta = $licencia->libro->rutaArchivoDigital;

        return $ruta !== null && Storage::disk('local')->exists($ruta);
    }

    private function cliente(Request $request): Cliente
    {
        return $this->cuentas->fichaCliente($request->user());
    }

    private function licenciaPropia(Request $request, int $licencia): LicenciaLectura
    {
        return LicenciaLectura::with(['estado', 'factura.estado', 'libro'])
            ->where('clienteId', $this->cliente($request)->clienteId)->findOrFail($licencia);
    }
}
