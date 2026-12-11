<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tienda\PagoTarjetaRequest;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\OrdenVenta;
use App\Services\CarritoService;
use App\Services\PagoSimuladoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pago con tarjeta de prueba de un pedido propio. */
class PagoController extends Controller
{
    public function __construct(private CarritoService $carrito, private PagoSimuladoService $pagos) {}

    public function show(Request $request, int $orden): View|RedirectResponse
    {
        $pedido = $this->propio($request, $orden);
        if ($pedido->estado->codigo !== EstadoOrden::PENDIENTE) {
            return redirect()->route('pedidos.index')->with('status', "El pedido {$pedido->numeroOrden} ya no está pendiente de pago.");
        }

        return view('tienda.pago', [
            'pedido' => $pedido,
            'subtotal' => (float) $pedido->montoTotal,
            'isv' => round((float) $pedido->montoTotal * 0.15, 2),
            'tarjetas' => [
                ['4242 4242 4242 4242', 'Aprobada'],
                ['4000 0000 0000 0002', 'Rechazada por el banco'],
                ['4000 0000 0000 9995', 'Fondos insuficientes'],
            ],
        ]);
    }

    public function store(PagoTarjetaRequest $request, int $orden): RedirectResponse
    {
        $pedido = $this->propio($request, $orden);
        $pago = $this->pagos->pagar($pedido, $request->validated('numero'));

        if (! $pago->aprobado()) {
            return redirect()->route('pago.show', $pedido->ordenVentaId)
                ->withInput($request->only('nombre', 'vence'))
                ->with('pago_rechazado', "{$pago->motivo} No se hizo ningún cobro. Referencia {$pago->referencia}.");
        }

        $mensaje = "Pago aprobado (referencia {$pago->referencia}). Su pedido {$pedido->numeroOrden} quedó facturado.";
        $hayDigitales = $pedido->detalles->contains(fn ($d) => $d->modalidad->codigo === ModalidadLibro::DIGITAL);

        return redirect()->route($hayDigitales ? 'estanteria.biblioteca' : 'pedidos.index')
            ->with('status', $hayDigitales ? "{$mensaje} Sus libros digitales ya están en la biblioteca." : $mensaje);
    }

    private function propio(Request $request, int $orden): OrdenVenta
    {
        $cliente = $this->carrito->fichaCliente($request->user());

        return OrdenVenta::with(['estado', 'detalles.libro', 'detalles.modalidad'])
            ->where('clienteId', $cliente->clienteId)->findOrFail($orden);
    }
}
