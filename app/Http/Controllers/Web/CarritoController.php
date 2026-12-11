<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\OrdenVenta;
use App\Services\CarritoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Carrito, pedido y «Mis pedidos» del cliente. */
class CarritoController extends Controller
{
    public function __construct(private CarritoService $carrito) {}

    public function index(Request $request): View
    {
        $lineas = $this->carrito->lineas();

        return view('tienda.carrito', [
            'lineas' => $lineas,
            'total' => $lineas->sum('subtotal'),
            'cliente' => $this->carrito->fichaCliente($request->user()),
            'hayFisicos' => $lineas->contains('modalidad', ModalidadLibro::FISICA),
        ]);
    }

    public function agregar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'modalidad' => ['required', Rule::in([ModalidadLibro::FISICA, ModalidadLibro::DIGITAL])],
            'cantidad' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $libro = $this->carrito->agregar($request->user(), (int) $datos['libroId'], $datos['modalidad'], (int) ($datos['cantidad'] ?? 1));

        return redirect()->route('tienda.show', $libro->libroId)->with('status', "«{$libro->titulo}» se agregó al carrito.");
    }

    public function quitar(string $linea): RedirectResponse
    {
        $this->carrito->quitar($linea);

        return redirect()->route('carrito.index')->with('status', 'Libro quitado del carrito.');
    }

    public function comprar(Request $request): RedirectResponse
    {
        $hayFisicos = $this->carrito->lineas()->contains('modalidad', ModalidadLibro::FISICA);
        $datos = $request->validate(
            ['direccionEnvio' => [$hayFisicos ? 'required' : 'nullable', 'string', 'max:255']],
            attributes: ['direccionEnvio' => 'dirección de entrega'],
        );
        $orden = $this->carrito->comprar($request->user(), $datos['direccionEnvio'] ?? null);

        return redirect()->route('pedidos.index')
            ->with('status', "Pedido {$orden->numeroOrden} recibido. La librería lo confirmará y le indicará cómo pagar.");
    }

    public function pedidos(Request $request): View
    {
        $cliente = $this->carrito->fichaCliente($request->user());

        return view('tienda.pedidos', [
            'pedidos' => OrdenVenta::with(['estado', 'detalles.libro'])
                ->where('clienteId', $cliente->clienteId)
                ->orderByDesc('ordenVentaId')->paginate(10),
        ]);
    }
}
