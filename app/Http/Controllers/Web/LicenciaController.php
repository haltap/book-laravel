<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Licencia\AvanceLicenciaRequest;
use App\Http\Requests\Licencia\IndexLicenciaRequest;
use App\Http\Requests\Licencia\OtorgarLicenciaRequest;
use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\LicenciaLectura;
use App\Queries\LicenciaQuery;
use App\Services\LicenciaService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Pantallas Blade de licencias de lectura y lector virtual. */
class LicenciaController extends Controller
{
    public function __construct(private LicenciaService $servicio) {}

    public function index(IndexLicenciaRequest $request, LicenciaQuery $consulta): View
    {
        $licencias = $consulta->paginar($request->validated());

        if ($request->ajax()) {
            return view('licencias._tabla', compact('licencias'));
        }

        return view('licencias.index', [
            'licencias' => $licencias,
            'filtros' => $request->validated(),
            'estados' => EstadoLicencia::activos()->orderBy('estadoLicenciaId')->get(),
            'etapas' => IndexLicenciaRequest::ETAPAS,
            'porPagina' => ListadoRequest::POR_PAGINA,
        ]);
    }

    public function create(LicenciaQuery $consulta): View
    {
        return view('licencias.create', ['compras' => $consulta->comprasSinLicencia()]);
    }

    public function store(OtorgarLicenciaRequest $request): RedirectResponse
    {
        $licencia = $this->servicio->otorgar($request->validated());

        return redirect()->route('licencias.show', $licencia->licenciaLecturaId)
            ->with('status', "Licencia {$licencia->codigoLicencia} activa: {$licencia->cliente->nombreCompleto} ya puede leer «{$licencia->libro->titulo}».");
    }

    public function show(int $licencia): View
    {
        $licencia = LicenciaLectura::with(['cliente', 'libro', 'factura.estado', 'estado'])->findOrFail($licencia);

        return view('licencias.show', ['licencia' => $licencia, 'puedeLeer' => $this->servicio->puedeLeer($licencia)]);
    }

    /** Formulario del avance de lectura. */
    public function edit(int $licencia): View|RedirectResponse
    {
        $licencia = LicenciaLectura::with(['cliente', 'libro', 'estado'])->findOrFail($licencia);
        if ($licencia->estado->codigo !== EstadoLicencia::ACTIVA) {
            return redirect()->route('licencias.show', $licencia->licenciaLecturaId)
                ->withErrors(['estado' => 'Solo se registra avance en una licencia activa.']);
        }

        return view('licencias.edit', compact('licencia'));
    }

    public function update(AvanceLicenciaRequest $request, int $licencia): RedirectResponse
    {
        $licencia = $this->servicio->actualizarAvance($licencia, $request->validated());
        $destino = $request->boolean('desde_lector') ? 'licencias.leer' : 'licencias.show';

        return redirect()->route($destino, $licencia->licenciaLecturaId)
            ->with('status', "Avance guardado: página {$licencia->paginaActual}, {$licencia->porcentajeAvance} %.");
    }

    public function revocar(int $licencia): RedirectResponse
    {
        $licencia = $this->servicio->revocar($licencia);

        return redirect()->route('licencias.show', $licencia->licenciaLecturaId)
            ->with('status', "Licencia {$licencia->codigoLicencia} revocada: ya no se puede abrir el lector.");
    }

    public function reactivar(int $licencia): RedirectResponse
    {
        $licencia = $this->servicio->reactivar($licencia);

        return redirect()->route('licencias.show', $licencia->licenciaLecturaId)
            ->with('status', "Licencia {$licencia->codigoLicencia} reactivada.");
    }

    public function destroy(int $licencia): RedirectResponse
    {
        $codigo = LicenciaLectura::findOrFail($licencia)->codigoLicencia;
        $this->servicio->eliminar($licencia);

        return redirect()->to(Listado::primeraPagina('licencias'))->with('status', "Licencia {$codigo} eliminada.");
    }

    /** Lector virtual: valida en el servidor (403 si no puede leer) y registra el acceso. */
    public function leer(int $licencia): View
    {
        $licencia = $this->servicio->registrarAcceso($licencia);

        return view('licencias.leer', [
            'licencia' => $licencia,
            'hayArchivo' => $licencia->libro->rutaArchivoDigital !== null
                && Storage::disk('local')->exists($licencia->libro->rutaArchivoDigital),
        ]);
    }

    /** Archivo del libro, servido solo con licencia válida; nunca desde una ruta pública. */
    public function archivo(int $licencia): BinaryFileResponse
    {
        $licencia = LicenciaLectura::with(['estado', 'factura.estado', 'libro'])->findOrFail($licencia);
        abort_unless($this->servicio->puedeLeer($licencia), 403, 'La licencia no permite leer este libro.');

        $ruta = $licencia->libro->rutaArchivoDigital;
        abort_unless($ruta !== null && Storage::disk('local')->exists($ruta), 404);

        // response()->file admite peticiones por rangos: importa en libros pesados.
        return response()->file(Storage::disk('local')->path($ruta), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($ruta).'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
