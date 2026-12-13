<?php

namespace App\Services;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\SecuenciaDocumento;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Carrito de la tienda (guardado en la sesión como «libroId-MODALIDAD» => cantidad)
 * y su conversión en una orden de venta PENDIENTE. El precio siempre sale del
 * libro: nunca se recibe del navegador.
 */
class CarritoService
{
    private const CLAVE = 'carrito';

    public function __construct(
        private OrdenVentaService $ordenes,
        private NumeracionService $numeracion,
        private ComprasDigitales $digitales,
    ) {}

    /**
     * Ficha de cliente del usuario. Se crea al confirmar el correo; si ya había un
     * cliente con ese correo (registrado por el personal) se enlaza con él.
     */
    public function fichaCliente(User $usuario): Cliente
    {
        return DB::transaction(function () use ($usuario) {
            $cliente = $usuario->clienteId !== null
                ? Cliente::withTrashed()->find($usuario->clienteId)
                : Cliente::withTrashed()->where('correo', $usuario->email)->lockForUpdate()->first();

            if ($cliente === null) {
                $cliente = new Cliente([
                    'nombreCompleto' => $usuario->name,
                    'correo' => $usuario->email,
                    'telefono' => $usuario->telefono,
                    'estadoRegistroId' => EstadoRegistro::idDe(EstadoRegistro::ACTIVO),
                ]);
                $cliente->codigo = $this->numeracion->siguiente(SecuenciaDocumento::CLIENTES);
                $cliente->save();
            }

            if ($usuario->clienteId !== $cliente->clienteId) {
                $usuario->forceFill(['clienteId' => $cliente->clienteId])->save();
            }

            return $cliente;
        });
    }

    public function agregar(User $usuario, int $libroId, string $modalidad, int $cantidad): Libro
    {
        $libro = Libro::with('formato')->findOrFail($libroId);
        $clave = "{$libro->libroId}-{$modalidad}";
        $carrito = session(self::CLAVE, []);
        $nueva = $modalidad === ModalidadLibro::DIGITAL ? 1 : ($carrito[$clave] ?? 0) + $cantidad;

        $this->validarLinea($this->fichaCliente($usuario), $libro, $modalidad, $nueva);
        $carrito[$clave] = $nueva;
        session([self::CLAVE => $carrito]);

        return $libro;
    }

    /** Fija la cantidad de una línea que ya está en el carrito, con las mismas reglas que al agregar. */
    public function cambiar(User $usuario, string $clave, int $cantidad): void
    {
        $carrito = session(self::CLAVE, []);
        if (! isset($carrito[$clave])) {
            throw ValidationException::withMessages(['carrito' => 'Ese libro ya no está en su carrito.']);
        }
        [$libroId, $modalidad] = explode('-', $clave, 2);
        $cantidad = $modalidad === ModalidadLibro::DIGITAL ? 1 : $cantidad;

        $this->validarLinea($this->fichaCliente($usuario), Libro::with('formato')->findOrFail((int) $libroId), $modalidad, $cantidad);
        $carrito[$clave] = $cantidad;
        session([self::CLAVE => $carrito]);
    }

    public function quitar(string $clave): void
    {
        $carrito = session(self::CLAVE, []);
        unset($carrito[$clave]);
        session([self::CLAVE => $carrito]);
    }

    public function cantidad(): int
    {
        return (int) array_sum(session(self::CLAVE, []));
    }

    /** @return Collection<int, array{clave: string, libro: Libro, modalidad: string, cantidad: int, subtotal: float}> */
    public function lineas(): Collection
    {
        $carrito = session(self::CLAVE, []);
        $libros = Libro::with(['formato', 'autores'])
            ->whereIn('libroId', array_map(fn ($clave) => (int) $clave, array_keys($carrito)))
            ->get()->keyBy('libroId');
        // Un libro retirado del catálogo sale del carrito (y de su contador).
        $carrito = array_filter($carrito, fn (string $clave) => $libros->has((int) $clave), ARRAY_FILTER_USE_KEY);
        session([self::CLAVE => $carrito]);

        return collect($carrito)->map(function (int $cantidad, string $clave) use ($libros) {
            [$libroId, $modalidad] = explode('-', $clave, 2);
            $libro = $libros->get((int) $libroId);

            return $libro === null ? null : [
                'clave' => $clave,
                'libro' => $libro,
                'modalidad' => $modalidad,
                'cantidad' => $cantidad,
                'subtotal' => round($cantidad * (float) $libro->precioVenta, 2),
            ];
        })->filter()->values();
    }

    /**
     * El cliente anula su propio pedido mientras siga PENDIENTE (aún sin existencias descontadas ni factura).
     * Cualquier otro estado se rechaza con un mensaje claro; el pedido ajeno responde 404.
     */
    public function cancelarPedido(User $usuario, int $ordenVentaId): OrdenVenta
    {
        $cliente = $this->fichaCliente($usuario);
        $orden = OrdenVenta::with('estado')->where('clienteId', $cliente->clienteId)->findOrFail($ordenVentaId);

        if ($orden->estado->codigo !== EstadoOrden::PENDIENTE) {
            throw ValidationException::withMessages(['pedido' => "El pedido {$orden->numeroOrden} ya no se puede cancelar desde aquí porque está ".mb_strtolower($orden->estado->nombre).'.']);
        }

        return $this->ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::CANCELADA);
    }

    public function comprar(User $usuario, ?string $direccion): OrdenVenta
    {
        $lineas = $this->lineas();
        if ($lineas->isEmpty()) {
            throw ValidationException::withMessages(['carrito' => 'Su carrito está vacío.']);
        }
        $cliente = $this->fichaCliente($usuario);
        if ($cliente->trashed() || $cliente->estadoRegistroId !== EstadoRegistro::idDe(EstadoRegistro::ACTIVO)) {
            throw ValidationException::withMessages(['carrito' => 'Su cuenta de cliente está inactiva. Comuníquese con la librería.']);
        }
        foreach ($lineas as $linea) {
            $this->validarLinea($cliente, $linea['libro'], $linea['modalidad'], $linea['cantidad']);
        }

        $orden = $this->ordenes->crear([
            'clienteId' => $cliente->clienteId,
            'direccionEnvio' => $direccion,
            'detalles' => $lineas->map(fn ($l) => [
                'libroId' => $l['libro']->libroId,
                'modalidadLibroId' => ModalidadLibro::idDe($l['modalidad']),
                'cantidad' => $l['cantidad'],
            ])->all(),
        ]);
        session()->forget(self::CLAVE);

        return $orden;
    }

    private function validarLinea(Cliente $cliente, Libro $libro, string $modalidad, int $cantidad): void
    {
        $error = fn (string $mensaje) => throw ValidationException::withMessages(['carrito' => $mensaje]);

        if ($modalidad === ModalidadLibro::DIGITAL) {
            if (! $libro->formato->permiteDigital) {
                $error("«{$libro->titulo}» no se vende en formato digital.");
            }
            if ($this->digitales->propias($cliente->clienteId)->has($libro->libroId)) {
                $error("Ya tiene «{$libro->titulo}» en su biblioteca.");
            }
            if ($pedido = $this->digitales->enCurso($cliente->clienteId)->get($libro->libroId)) {
                $error("Ya pidió «{$libro->titulo}» en digital (pedido {$pedido->numeroOrden}). Se activará al registrar el pago.");
            }

            return;
        }
        if (! $libro->formato->permiteFisico) {
            $error("«{$libro->titulo}» no se vende en formato físico.");
        }
        if ($libro->existenciasFisicas < $cantidad) {
            $error($libro->existenciasFisicas === 0
                ? "«{$libro->titulo}» está agotado."
                : "De «{$libro->titulo}» solo quedan {$libro->existenciasFisicas}.");
        }
    }
}
