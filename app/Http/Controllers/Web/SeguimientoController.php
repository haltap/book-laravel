<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListadoRequest;
use App\Http\Requests\Seguimiento\GuardarSeguimientoRequest;
use App\Http\Requests\Seguimiento\IndexSeguimientoRequest;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use App\Queries\SeguimientoQuery;
use App\Services\SeguimientoService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Pantallas Blade de favoritos y lista de espera. */
class SeguimientoController extends Controller
{
    public function __construct(private SeguimientoService $servicio) {}

    public function index(IndexSeguimientoRequest $request, SeguimientoQuery $consulta): View
    {
        $seguimientos = $consulta->paginar($request->validated());

        if ($request->ajax()) {
            return view('seguimientos._tabla', compact('seguimientos'));
        }

        return view('seguimientos.index', [
            'seguimientos' => $seguimientos,
            'filtros' => $request->validated(),
            'tipos' => TipoSeguimiento::activos()->orderBy('tipoSeguimientoId')->get(),
            'estados' => EstadoNotificacion::activos()->orderBy('estadoNotificacionId')->get(),
            'masEsperados' => $consulta->masEsperados(),
            'indicadores' => $consulta->indicadores(),
            'rankingEspera' => $consulta->rankingEspera(),
            'masFavoritos' => $consulta->masFavoritos(),
            'porPagina' => ListadoRequest::POR_PAGINA,
        ]);
    }

    public function create(): View
    {
        return view('seguimientos.form', [
            'seguimiento' => new SeguimientoLibro,
            'clientes' => Cliente::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
                ->orderBy('nombreCompleto')->get(['clienteId', 'codigo', 'nombreCompleto']),
            'libros' => Libro::with('formato')->orderBy('titulo')->get(),
        ]);
    }

    public function store(GuardarSeguimientoRequest $request): RedirectResponse
    {
        $seguimiento = $this->servicio->crear($request->validated());

        return redirect()->route('seguimientos.show', $seguimiento->seguimientoLibroId)
            ->with('status', "Solicitud {$seguimiento->codigoSolicitud}: «{$seguimiento->libro->titulo}» agregado a {$this->destino($seguimiento)} de {$seguimiento->cliente->nombreCompleto}.");
    }

    public function show(int $seguimiento): View
    {
        return view('seguimientos.show', [
            'seguimiento' => SeguimientoLibro::with(['cliente', 'libro.formato', 'tipo', 'estadoNotificacion'])->findOrFail($seguimiento),
        ]);
    }

    public function edit(int $seguimiento): View
    {
        return view('seguimientos.form', [
            'seguimiento' => SeguimientoLibro::with(['cliente', 'libro.formato', 'tipo'])->findOrFail($seguimiento),
        ]);
    }

    public function update(GuardarSeguimientoRequest $request, int $seguimiento): RedirectResponse
    {
        $seguimiento = $this->servicio->actualizar($seguimiento, $request->validated());

        return redirect()->route('seguimientos.show', $seguimiento->seguimientoLibroId)
            ->with('status', "Solicitud {$seguimiento->codigoSolicitud} ahora está en {$this->destino($seguimiento)}.");
    }

    public function avisar(int $seguimiento): RedirectResponse
    {
        $seguimiento = $this->servicio->avisar($seguimiento);

        return redirect()->route('seguimientos.show', $seguimiento->seguimientoLibroId)
            ->with('status', "Se envió el aviso de disponibilidad a {$seguimiento->cliente->correo}.");
    }

    public function destroy(int $seguimiento): RedirectResponse
    {
        $codigo = SeguimientoLibro::findOrFail($seguimiento)->codigoSolicitud;
        $this->servicio->eliminar($seguimiento);

        return redirect()->to(Listado::primeraPagina('seguimientos'))->with('status', "Solicitud {$codigo} eliminada.");
    }

    private function destino(SeguimientoLibro $seguimiento): string
    {
        return $seguimiento->tipo->codigo === TipoSeguimiento::FAVORITO ? 'favoritos' : 'la lista de espera';
    }
}
