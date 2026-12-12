<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Catalogos\EstadoOrden;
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

    public function agregar(Request $request): RedirectResponse|View
    {
        $datos = $request->validate([
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'modalidad' => ['required', Rule::in([ModalidadLibro::FISICA, ModalidadLibro::DIGITAL])],
            'cantidad' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $libro = $this->carrito->agregar($request->user(), (int) $datos['libroId'], $datos['modalidad'], (int) ($datos['cantidad'] ?? 1));

        if ($request->ajax()) {
            return view('tienda._minicarrito'); // el panel lateral se refresca sin salir de la página
        }

        return redirect()->route('tienda.show', $libro->libroId)->with('status', "«{$libro->titulo}» se agregó al carrito.");
    }

    public function cambiar(Request $request, string $linea): RedirectResponse|View
    {
        $datos = $request->validate(['cantidad' => ['required', 'integer', 'min:1', 'max:99']]);
        $this->carrito->cambiar($request->user(), $linea, (int) $datos['cantidad']);

        return $request->ajax() ? view('tienda._minicarrito') : redirect()->route('carrito.index')->with('status', 'Cantidad actualizada.');
    }

    public function quitar(Request $request, string $linea): RedirectResponse|View
    {
        $this->carrito->quitar($linea);
        if ($request->ajax()) {
            return view('tienda._minicarrito');
        }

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

        return redirect()->route('pago.show', $orden->ordenVentaId)
            ->with('status', "Pedido {$orden->numeroOrden} creado. Falta el pago para confirmarlo.");
    }

    /** Grupos de estados para filtrar «Mis pedidos». */
    public const GRUPOS = [
        'por_pagar' => ['Por pagar', [EstadoOrden::PENDIENTE]],
        'en_proceso' => ['En proceso', [EstadoOrden::CONFIRMADA, EstadoOrden::FACTURADA, EstadoOrden::ENVIADA]],
        'entregados' => ['Entregados', [EstadoOrden::ENTREGADA]],
        'cancelados' => ['Cancelados', [EstadoOrden::CANCELADA]],
    ];

    public function pedidos(Request $request): View
    {
        $cliente = $this->carrito->fichaCliente($request->user());
        $filtros = $request->validate(['estado' => ['nullable', Rule::in(array_keys(self::GRUPOS))]]);
        $grupo = $filtros['estado'] ?? null;

        $conteos = OrdenVenta::where('clienteId', $cliente->clienteId)
            ->join('estadosOrden', 'estadosOrden.estadoOrdenId', '=', 'ordenesVenta.estadoOrdenId')
            ->selectRaw('estadosOrden.codigo as codigo, count(*) as total')->groupBy('estadosOrden.codigo')->pluck('total', 'codigo');

        return view('tienda.pedidos', [
            'pedidos' => OrdenVenta::with(['estado', 'detalles.libro', 'detalles.modalidad', 'facturas.estado', 'facturas.metodoPago'])
                ->where('clienteId', $cliente->clienteId)
                ->when($grupo, fn ($q, string $g) => $q->whereHas('estado', fn ($e) => $e->whereIn('codigo', self::GRUPOS[$g][1])))
                ->orderByDesc('ordenVentaId')->paginate(8)->withQueryString(),
            'grupo' => $grupo,
            'grupos' => collect(self::GRUPOS)->map(fn ($g) => ['texto' => $g[0], 'total' => collect($g[1])->sum(fn ($c) => (int) ($conteos[$c] ?? 0))]),
            'totalTodos' => (int) $conteos->sum(),
        ]);
    }

    public function cancelar(Request $request, int $orden): RedirectResponse
    {
        $pedido = $this->carrito->cancelarPedido($request->user(), $orden);

        return back()->with('status', "Pedido {$pedido->numeroOrden} cancelado. No se hizo ningún cobro.");
    }
}
