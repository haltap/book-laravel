<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Factura;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\SecuenciaDocumento;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de negocio de las órdenes de venta, compartidas por las pantallas web y la API.
 *
 * Ciclo de vida:
 *   PENDIENTE  -> CONFIRMADA (descuenta existencias) | CANCELADA
 *   CONFIRMADA -> FACTURADA (lo hace FacturaService)  | CANCELADA (devuelve existencias)
 *   FACTURADA  -> ENVIADA | ENTREGADA
 *   ENVIADA    -> ENTREGADA
 * Una orden FACTURADA o ENVIADA se cancela anulando su factura.
 */
class OrdenVentaService
{
    /** Transiciones que se pueden pedir directamente desde la pantalla o la API. */
    private const TRANSICIONES = [
        EstadoOrden::PENDIENTE => [EstadoOrden::CONFIRMADA, EstadoOrden::CANCELADA],
        EstadoOrden::CONFIRMADA => [EstadoOrden::CANCELADA],
        EstadoOrden::FACTURADA => [EstadoOrden::ENVIADA, EstadoOrden::ENTREGADA],
        EstadoOrden::ENVIADA => [EstadoOrden::ENTREGADA],
    ];

    /** Estados en los que la orden ya descontó existencias físicas. */
    private const CON_EXISTENCIAS_DESCONTADAS = [
        EstadoOrden::CONFIRMADA, EstadoOrden::FACTURADA, EstadoOrden::ENVIADA, EstadoOrden::ENTREGADA,
    ];

    public function __construct(private NumeracionService $numeracion, private LicenciaService $licencias) {}

    /**
     * @param  array{clienteId: int, direccionEnvio?: ?string, detalles: array<int, array<string, mixed>>}  $datos
     */
    public function crear(array $datos): OrdenVenta
    {
        return DB::transaction(function () use ($datos) {
            $cliente = Cliente::findOrFail($datos['clienteId']);

            $orden = new OrdenVenta([
                'clienteId' => $cliente->clienteId,
                'fechaOrden' => now(),
                'direccionEnvio' => $datos['direccionEnvio'] ?? null ?: $cliente->direccionEnvio,
                'estadoOrdenId' => EstadoOrden::idDe(EstadoOrden::PENDIENTE),
            ]);
            $orden->numeroOrden = $this->numeracion->siguiente(SecuenciaDocumento::ORDENES);
            $orden->save();

            $this->guardarDetalles($orden, $datos['detalles']);

            return $this->cargar($orden);
        });
    }

    /**
     * Alta desde la administración: una orden solo digital no reserva existencias ni se
     * envía, así que queda confirmada y lista para facturar. (La tienda usa crear(): allí
     * el pedido espera el pago del cliente.)
     *
     * @param  array<string, mixed>  $datos
     */
    public function crearDesdeAdministracion(array $datos): OrdenVenta
    {
        return DB::transaction(function () use ($datos) {
            $orden = $this->crear($datos);

            return $orden->soloDigitales()
                ? $this->cambiarEstado($orden->ordenVentaId, EstadoOrden::CONFIRMADA)
                : $orden;
        });
    }

    /**
     * Solo una orden PENDIENTE se puede editar; el detalle se reemplaza completo.
     *
     * @param  array{clienteId: int, direccionEnvio?: ?string, detalles: array<int, array<string, mixed>>}  $datos
     */
    public function actualizar(int $ordenVentaId, array $datos): OrdenVenta
    {
        return DB::transaction(function () use ($ordenVentaId, $datos) {
            $orden = OrdenVenta::with('estado')->lockForUpdate()->findOrFail($ordenVentaId);
            $this->exigirEstado($orden, [EstadoOrden::PENDIENTE], 'Solo se puede editar una orden pendiente.');

            $cliente = Cliente::findOrFail($datos['clienteId']);
            $orden->clienteId = $cliente->clienteId;
            $orden->direccionEnvio = $datos['direccionEnvio'] ?? null ?: $cliente->direccionEnvio;

            $orden->detalles()->delete();
            $this->guardarDetalles($orden, $datos['detalles']);

            return $this->cargar($orden);
        });
    }

    /**
     * Borrado suave desde cualquier estado. Primero se deshace la venta: se anulan y
     * eliminan sus facturas, se revocan las licencias y vuelven las existencias.
     */
    public function eliminar(int $ordenVentaId): void
    {
        DB::transaction(function () use ($ordenVentaId) {
            $orden = OrdenVenta::with(['estado', 'detalles.modalidad'])->lockForUpdate()->findOrFail($ordenVentaId);

            foreach ($orden->facturas()->with('estado')->lockForUpdate()->get() as $factura) {
                $this->anularParaEliminar($factura, 'Eliminada junto con su orden.');
                if ($factura->delete() === false) {
                    throw new \RuntimeException('No se pudo eliminar la factura.');
                }
            }

            $this->deshacer($orden);
            if ($orden->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la orden.');
            }
        });
    }

    /** Devuelve las existencias y deja la orden cancelada. Debe llamarse dentro de una transacción. */
    public function deshacer(OrdenVenta $orden): void
    {
        $orden->load(['estado', 'detalles.modalidad']);
        if (in_array($orden->estado->codigo, self::CON_EXISTENCIAS_DESCONTADAS, true)) {
            $this->devolverExistencias($orden);
        }
        $orden->estadoOrdenId = EstadoOrden::idDe(EstadoOrden::CANCELADA);
        $orden->save();
        $orden->unsetRelation('estado');
    }

    /** Anula (sin borrar) una factura que se va a eliminar y cierra el acceso a sus libros digitales. */
    public function anularParaEliminar(Factura $factura, string $motivo): void
    {
        if ($factura->estado->codigo === EstadoFactura::ANULADA) {
            return;
        }
        $this->licencias->revocarDeFactura($factura);
        $factura->estadoFacturaId = EstadoFactura::idDe(EstadoFactura::ANULADA);
        $factura->fechaAnulacion = now();
        $factura->motivoAnulacion = $motivo;
        $factura->save();
    }

    /** Cambia el estado aplicando la regla de existencias que corresponda. */
    public function cambiarEstado(int $ordenVentaId, string $nuevoEstado): OrdenVenta
    {
        return DB::transaction(function () use ($ordenVentaId, $nuevoEstado) {
            $orden = OrdenVenta::with(['estado', 'detalles.modalidad'])->lockForUpdate()->findOrFail($ordenVentaId);
            $actual = $orden->estado->codigo;

            if (! in_array($nuevoEstado, self::TRANSICIONES[$actual] ?? [], true)) {
                throw ValidationException::withMessages([
                    'estado' => "No se puede pasar la orden de {$orden->estado->nombre} a ".mb_strtolower($nuevoEstado).'.',
                ]);
            }

            if ($nuevoEstado === EstadoOrden::CONFIRMADA) {
                $this->descontarExistencias($orden);
            }

            if ($nuevoEstado === EstadoOrden::CANCELADA && in_array($actual, self::CON_EXISTENCIAS_DESCONTADAS, true)) {
                $this->devolverExistencias($orden);
            }

            $orden->estadoOrdenId = EstadoOrden::idDe($nuevoEstado);
            $orden->save();

            return $this->cargar($orden);
        });
    }

    /**
     * Usado por FacturaService al anular una factura: cancela la orden y devuelve
     * existencias aunque esté FACTURADA o ENVIADA. Debe llamarse dentro de su transacción.
     */
    public function cancelarPorAnulacion(OrdenVenta $orden): void
    {
        $orden->loadMissing(['estado', 'detalles.modalidad']);
        if ($orden->estado->codigo === EstadoOrden::ENTREGADA) {
            throw ValidationException::withMessages([
                'estado' => 'No se puede anular la factura de una orden ya entregada.',
            ]);
        }
        if (in_array($orden->estado->codigo, self::CON_EXISTENCIAS_DESCONTADAS, true)) {
            $this->devolverExistencias($orden);
        }
        $orden->estadoOrdenId = EstadoOrden::idDe(EstadoOrden::CANCELADA);
        $orden->save();
    }

    /** True si la orden tiene una factura no anulada. */
    public function tieneFacturaVigente(OrdenVenta $orden): bool
    {
        return $orden->facturas()
            ->whereHas('estado', fn ($q) => $q->where('codigo', '<>', EstadoFactura::ANULADA))
            ->exists();
    }

    /**
     * Valida y guarda las líneas: formato del libro compatible con la modalidad,
     * digitales con cantidad 1, sin líneas repetidas y precio tomado del libro si
     * no se indica. Recalcula montoTotal.
     *
     * @param  array<int, array<string, mixed>>  $detalles
     */
    private function guardarDetalles(OrdenVenta $orden, array $detalles): void
    {
        $vistos = [];
        foreach (array_values($detalles) as $i => $linea) {
            $libro = Libro::with('formato')->findOrFail($linea['libroId']);
            $modalidad = ModalidadLibro::findOrFail($linea['modalidadLibroId']);
            $campo = "detalles.{$i}";

            $clave = $libro->libroId.'-'.$modalidad->modalidadLibroId;
            if (isset($vistos[$clave])) {
                throw ValidationException::withMessages([
                    "{$campo}.libroId" => "«{$libro->titulo}» está repetido con la misma modalidad.",
                ]);
            }
            $vistos[$clave] = true;

            $esFisica = $modalidad->codigo === ModalidadLibro::FISICA;
            if (($esFisica && ! $libro->formato->permiteFisico) || (! $esFisica && ! $libro->formato->permiteDigital)) {
                throw ValidationException::withMessages([
                    "{$campo}.modalidadLibroId" => "«{$libro->titulo}» no se vende en modalidad ".mb_strtolower($modalidad->nombre).'.',
                ]);
            }

            $cantidad = (int) $linea['cantidad'];
            if (! $esFisica && $cantidad !== 1) {
                throw ValidationException::withMessages([
                    "{$campo}.cantidad" => 'Un libro digital se vende con cantidad 1.',
                ]);
            }

            $orden->detalles()->create([
                'libroId' => $libro->libroId,
                'modalidadLibroId' => $modalidad->modalidadLibroId,
                'cantidad' => $cantidad,
                'precioUnitario' => $linea['precioUnitario'] ?? $libro->precioVenta,
            ]);
        }

        // subtotalLinea lo calcula la base de datos; el total se suma desde ahí.
        $orden->montoTotal = $orden->detalles()->sum('subtotalLinea');
        $orden->isDirty() ? $orden->save() : $orden->touch();
    }

    private function descontarExistencias(OrdenVenta $orden): void
    {
        foreach ($this->lineasFisicas($orden) as $libroId => $cantidad) {
            // lockForUpdate evita que dos confirmaciones simultáneas vendan el mismo ejemplar.
            $libro = Libro::lockForUpdate()->findOrFail($libroId);
            if ($libro->existenciasFisicas < $cantidad) {
                throw ValidationException::withMessages([
                    'estado' => "Existencias insuficientes de «{$libro->titulo}»: hay {$libro->existenciasFisicas} y se piden {$cantidad}.",
                ]);
            }
            $libro->existenciasFisicas -= $cantidad;
            $libro->save();
        }
    }

    private function devolverExistencias(OrdenVenta $orden): void
    {
        foreach ($this->lineasFisicas($orden) as $libroId => $cantidad) {
            $libro = Libro::withTrashed()->lockForUpdate()->findOrFail($libroId);
            $libro->existenciasFisicas += $cantidad;
            $libro->save();
        }
    }

    /** @return array<int, int> libroId => cantidad de las líneas físicas */
    private function lineasFisicas(OrdenVenta $orden): array
    {
        return $orden->detalles
            ->filter(fn ($d) => $d->modalidad->codigo === ModalidadLibro::FISICA)
            ->mapWithKeys(fn ($d) => [$d->libroId => $d->cantidad])
            ->all();
    }

    /** @param  array<int, string>  $permitidos */
    private function exigirEstado(OrdenVenta $orden, array $permitidos, string $mensaje): void
    {
        if (! in_array($orden->estado->codigo, $permitidos, true)) {
            throw ValidationException::withMessages(['estado' => $mensaje]);
        }
    }

    private function cargar(OrdenVenta $orden): OrdenVenta
    {
        return $orden->fresh(['cliente', 'estado', 'detalles.libro', 'detalles.modalidad']);
    }
}
