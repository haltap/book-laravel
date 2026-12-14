<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrdenVenta\CambiarEstadoOrdenRequest;
use App\Http\Requests\OrdenVenta\GuardarOrdenVentaRequest;
use App\Http\Requests\OrdenVenta\IndexOrdenVentaRequest;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Queries\OrdenVentaQuery;
use App\Services\OrdenVentaService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Pantallas Blade (SSR) de órdenes de venta. */
class OrdenVentaController extends Controller
{
    public function __construct(private OrdenVentaService $servicio) {}

    /** Página completa en la primera visita; solo la tabla en peticiones AJAX. */
    public function index(IndexOrdenVentaRequest $request, OrdenVentaQuery $consulta): View
    {
        $ordenes = $consulta->paginar($request->validated());

        if ($request->ajax()) {
            return view('ordenes._tabla', compact('ordenes'));
        }

        return view('ordenes.index', [
            'ordenes' => $ordenes,
            'filtros' => $request->validated(),
            'estados' => EstadoOrden::activos()->orderBy('estadoOrdenId')->get(),
            'modalidades' => ModalidadLibro::activos()->orderBy('modalidadLibroId')->get(),
        ]);
    }

    public function create(): View
    {
        return view('ordenes.form', ['orden' => new OrdenVenta, ...$this->opciones()]);
    }

    public function store(GuardarOrdenVentaRequest $request): RedirectResponse
    {
        $orden = $this->servicio->crearDesdeAdministracion($request->validated());
        $lista = $orden->soloDigitales() ? ' Ya está lista para facturar.' : '';

        return redirect()->route('ordenes.show', $orden->ordenVentaId)
            ->with('status', "Orden {$orden->numeroOrden} creada.{$lista}");
    }

    public function show(int $orden): View
    {
        $orden = OrdenVenta::with(['cliente', 'estado', 'detalles.libro.autores', 'detalles.libro.formato', 'detalles.modalidad', 'facturas.estado'])
            ->findOrFail($orden);

        return view('ordenes.show', [
            'orden' => $orden,
            'acciones' => $this->accionesDisponibles($orden->estado->codigo),
        ]);
    }

    public function edit(int $orden): View|RedirectResponse
    {
        $orden = OrdenVenta::with(['estado', 'detalles'])->findOrFail($orden);
        if ($orden->estado->codigo !== EstadoOrden::PENDIENTE) {
            return redirect()->route('ordenes.show', $orden->ordenVentaId)
                ->withErrors(['estado' => 'Solo se puede editar una orden pendiente.']);
        }

        return view('ordenes.form', ['orden' => $orden, ...$this->opciones()]);
    }

    public function update(GuardarOrdenVentaRequest $request, int $orden): RedirectResponse
    {
        $orden = $this->servicio->actualizar($orden, $request->validated());

        return redirect()->route('ordenes.show', $orden->ordenVentaId)
            ->with('status', "Orden {$orden->numeroOrden} actualizada.");
    }

    public function cambiarEstado(CambiarEstadoOrdenRequest $request, int $orden): RedirectResponse
    {
        $orden = $this->servicio->cambiarEstado($orden, $request->validated('estado'));

        return redirect()->route('ordenes.show', $orden->ordenVentaId)
            ->with('status', "La orden {$orden->numeroOrden} ahora está {$orden->estado->nombre}.");
    }

    public function destroy(int $orden): RedirectResponse
    {
        $numero = OrdenVenta::findOrFail($orden)->numeroOrden;
        $this->servicio->eliminar($orden);

        return redirect()->to(Listado::primeraPagina('ordenes'))->with('status', "Orden {$numero} eliminada.");
    }

    /** @return array<string, mixed> listas para los selects del formulario */
    private function opciones(): array
    {
        return [
            'clientes' => Cliente::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
                ->orderBy('nombreCompleto')->get(['clienteId', 'codigo', 'nombreCompleto', 'direccionEnvio']),
            'libros' => Libro::with('formato')->orderBy('titulo')->get(),
            'modalidades' => ModalidadLibro::activos()->orderBy('modalidadLibroId')->get(),
        ];
    }

    /** @return array<string, string> estado destino => texto del botón */
    private function accionesDisponibles(string $estado): array
    {
        return match ($estado) {
            EstadoOrden::PENDIENTE => [EstadoOrden::CONFIRMADA => 'Confirmar', EstadoOrden::CANCELADA => 'Cancelar orden'],
            EstadoOrden::CONFIRMADA => [EstadoOrden::CANCELADA => 'Cancelar orden'],
            EstadoOrden::FACTURADA => [EstadoOrden::ENVIADA => 'Marcar enviada', EstadoOrden::ENTREGADA => 'Marcar entregada'],
            EstadoOrden::ENVIADA => [EstadoOrden::ENTREGADA => 'Marcar entregada'],
            default => [],
        };
    }
}
