<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Factura\ActualizarFacturaRequest;
use App\Http\Requests\Factura\AnularFacturaRequest;
use App\Http\Requests\Factura\EmitirFacturaRequest;
use App\Http\Requests\Factura\IndexFacturaRequest;
use App\Http\Requests\Factura\PagarFacturaRequest;
use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Factura;
use App\Models\OrdenVenta;
use App\Queries\FacturaQuery;
use App\Services\FacturaService;
use App\Support\Listado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pantallas Blade de facturación. */
class FacturaController extends Controller
{
    public function __construct(private FacturaService $servicio) {}

    public function index(IndexFacturaRequest $request, FacturaQuery $consulta): View
    {
        $facturas = $consulta->paginar($request->validated());

        if ($request->ajax()) {
            return view('facturas._tabla', compact('facturas'));
        }

        return view('facturas.index', [
            'facturas' => $facturas,
            'filtros' => $request->validated(),
            'estados' => EstadoFactura::activos()->orderBy('estadoFacturaId')->get(),
            'metodos' => MetodoPago::activos()->orderBy('metodoPagoId')->get(),
        ]);
    }

    /** ?orden={id} preselecciona la orden (botón «Emitir factura» de la orden). */
    public function create(Request $request): View
    {
        $ordenes = OrdenVenta::with(['cliente', 'detalles.modalidad'])
            ->whereHas('estado', fn ($q) => $q->where('codigo', EstadoOrden::CONFIRMADA))
            ->orderByDesc('ordenVentaId')->get();

        return view('facturas.create', [
            'ordenes' => $ordenes,
            'ordenSeleccionada' => $request->integer('orden') ?: null,
            'metodos' => MetodoPago::activos()->orderBy('metodoPagoId')->get(),
            'tasa' => Factura::TASA_ISV,
        ]);
    }

    public function store(EmitirFacturaRequest $request): RedirectResponse
    {
        $factura = $this->servicio->emitir($request->validated());

        return redirect()->route('facturas.show', $factura->facturaId)
            ->with('status', "Factura {$factura->numeroFactura} emitida.");
    }

    public function show(int $factura): View
    {
        return view('facturas.show', [
            'factura' => Factura::with(['orden', 'estado', 'metodoPago', 'detalles.modalidad', 'detalles.libro.autores', 'licencias.estado'])->findOrFail($factura),
        ]);
    }

    public function edit(int $factura): View|RedirectResponse
    {
        $factura = Factura::with('estado')->findOrFail($factura);
        if ($factura->estado->codigo !== EstadoFactura::EMITIDA) {
            return redirect()->route('facturas.show', $factura->facturaId)
                ->withErrors(['estado' => 'Solo se corrige una factura emitida (sin pagar ni anular).']);
        }

        return view('facturas.edit', [
            'factura' => $factura,
            'metodos' => MetodoPago::activos()->orderBy('metodoPagoId')->get(),
        ]);
    }

    public function update(ActualizarFacturaRequest $request, int $factura): RedirectResponse
    {
        $factura = $this->servicio->actualizar($factura, $request->validated());

        return redirect()->route('facturas.show', $factura->facturaId)
            ->with('status', "Factura {$factura->numeroFactura} actualizada.");
    }

    public function pagar(PagarFacturaRequest $request, int $factura): RedirectResponse
    {
        $factura = $this->servicio->pagar($factura, $request->validated('montoRecibido'));
        $licencias = $factura->licencias->count();

        return redirect()->route('facturas.show', $factura->facturaId)
            ->with('status', "Factura {$factura->numeroFactura} pagada.".($licencias ? " Se activaron {$licencias} licencias de lectura." : ''));
    }

    public function anular(AnularFacturaRequest $request, int $factura): RedirectResponse
    {
        $factura = $this->servicio->anular($factura, $request->validated('motivoAnulacion'));

        return redirect()->route('facturas.show', $factura->facturaId)
            ->with('status', "Factura {$factura->numeroFactura} anulada; la orden {$factura->orden->numeroOrden} quedó cancelada.");
    }

    public function destroy(int $factura): RedirectResponse
    {
        $numero = Factura::findOrFail($factura)->numeroFactura;
        $this->servicio->eliminar($factura);

        return redirect()->to(Listado::primeraPagina('facturas'))->with('status', "Factura {$numero} eliminada.");
    }
}
