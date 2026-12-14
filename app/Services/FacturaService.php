<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Factura;
use App\Models\OrdenVenta;
use App\Models\SecuenciaDocumento;
use App\Models\SeguimientoLibro;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de negocio de la facturación, compartidas por la web y la API.
 *
 *   Emitir: desde una orden CONFIRMADA sin factura vigente. Copia cliente, RTN y
 *           líneas (copia fiscal inmutable), numera 000-001-01-######## y pasa
 *           la orden a FACTURADA. ISV 15 % calculado por la base de datos.
 *   EMITIDA -> PAGADA: crea licencias de lectura de las líneas digitales y marca
 *           como COMPRADO el seguimiento (favorito o lista de deseados) del cliente.
 *   EMITIDA | PAGADA -> ANULADA: exige motivo, revoca las licencias y cancela la
 *           orden devolviendo las existencias.
 * Los montos nunca se editan: para corregirlos se anula y se emite otra factura.
 */
class FacturaService
{
    public function __construct(
        private NumeracionService $numeracion,
        private OrdenVentaService $ordenes,
        private LicenciaService $licencias,
    ) {}

    /** @param  array{ordenVentaId: int, metodoPagoId: int, descuento?: float|string|null}  $datos */
    public function emitir(array $datos): Factura
    {
        return DB::transaction(function () use ($datos) {
            $orden = OrdenVenta::with(['estado', 'cliente', 'detalles.libro'])
                ->lockForUpdate()->findOrFail($datos['ordenVentaId']);

            if ($orden->estado->codigo !== EstadoOrden::CONFIRMADA) {
                throw ValidationException::withMessages([
                    'ordenVentaId' => "Solo se factura una orden confirmada; la orden {$orden->numeroOrden} está ".mb_strtolower($orden->estado->nombre).'.',
                ]);
            }
            if ($this->ordenes->tieneFacturaVigente($orden)) {
                throw ValidationException::withMessages([
                    'ordenVentaId' => "La orden {$orden->numeroOrden} ya tiene una factura vigente.",
                ]);
            }

            $subtotal = (float) $orden->montoTotal;
            $descuento = round((float) ($datos['descuento'] ?? 0), 2);
            if ($descuento > $subtotal) {
                throw ValidationException::withMessages([
                    'descuento' => 'El descuento no puede ser mayor que el subtotal (L '.number_format($subtotal, 2).').',
                ]);
            }

            $this->exigirTarjetaSiDigital($orden, (int) $datos['metodoPagoId']);

            $factura = new Factura([
                'ordenVentaId' => $orden->ordenVentaId,
                'nombreCliente' => $orden->cliente->nombreCompleto,
                'rtnIdentidadCliente' => $orden->cliente->rtnIdentidad,
                'fechaEmision' => now(),
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'tasaImpuesto' => Factura::TASA_ISV,
                'metodoPagoId' => $datos['metodoPagoId'],
                'estadoFacturaId' => EstadoFactura::idDe(EstadoFactura::EMITIDA),
            ]);
            $factura->numeroFactura = $this->numeracion->siguiente(SecuenciaDocumento::FACTURAS);
            $factura->save();

            foreach ($orden->detalles as $detalle) {
                $factura->detalles()->create([
                    'libroId' => $detalle->libroId,
                    'modalidadLibroId' => $detalle->modalidadLibroId,
                    'isbn' => $detalle->libro->isbn,
                    'tituloLibro' => $detalle->libro->titulo,
                    'cantidad' => $detalle->cantidad,
                    'precioUnitario' => $detalle->precioUnitario,
                ]);
            }

            $orden->estadoOrdenId = EstadoOrden::idDe(EstadoOrden::FACTURADA);
            $orden->save();

            return $this->cargar($factura);
        });
    }

    /**
     * Solo se corrigen datos no monetarios mientras la factura está EMITIDA.
     *
     * @param  array{metodoPagoId: int, rtnIdentidadCliente?: ?string}  $datos
     */
    public function actualizar(int $facturaId, array $datos): Factura
    {
        return DB::transaction(function () use ($facturaId, $datos) {
            $factura = Factura::with('estado')->lockForUpdate()->findOrFail($facturaId);
            $this->exigirEstado($factura, [EstadoFactura::EMITIDA], 'Solo se corrige una factura emitida (sin pagar ni anular).');

            $this->exigirTarjetaSiDigital($factura->orden, (int) $datos['metodoPagoId']);
            $factura->metodoPagoId = $datos['metodoPagoId'];
            $factura->rtnIdentidadCliente = $datos['rtnIdentidadCliente'] ?? null ?: null;
            $factura->save();

            return $this->cargar($factura);
        });
    }

    /**
     * Marca la factura pagada. Si el método es EFECTIVO hay que indicar el efectivo recibido y debe cubrir
     * el total (el cambio es la diferencia); con otros métodos ese dato no aplica y se ignora.
     */
    public function pagar(int $facturaId, string|float|null $montoRecibido = null): Factura
    {
        return DB::transaction(function () use ($facturaId, $montoRecibido) {
            $factura = Factura::with(['estado', 'orden', 'detalles.modalidad'])->lockForUpdate()->findOrFail($facturaId);
            $this->exigirEstado($factura, [EstadoFactura::EMITIDA], 'Solo se puede pagar una factura emitida.');
            $factura->loadMissing('metodoPago');
            $this->exigirTarjetaSiDigital($factura->orden, (int) $factura->metodoPagoId);

            if ($factura->metodoPago->codigo === MetodoPago::EFECTIVO) {
                if ($montoRecibido === null || $montoRecibido === '') {
                    throw ValidationException::withMessages(['montoRecibido' => 'Indique el efectivo recibido para registrar el pago en efectivo.']);
                }
                $recibido = round((float) $montoRecibido, 2);
                $total = round((float) $factura->total, 2);
                if ($recibido < $total) {
                    throw ValidationException::withMessages(['montoRecibido' => 'El efectivo recibido (L '.number_format($recibido, 2).') no cubre el total de L '.number_format($total, 2).'.']);
                }
                $factura->montoRecibido = $recibido;
            }

            $factura->estadoFacturaId = EstadoFactura::idDe(EstadoFactura::PAGADA);
            $factura->fechaPago = now();
            $factura->save();

            $clienteId = $factura->orden->clienteId;
            foreach ($factura->detalles as $detalle) {
                if ($detalle->modalidad->codigo === ModalidadLibro::DIGITAL) {
                    $this->licencias->activar($factura, $detalle->libroId);
                }
            }

            // Favoritos y lista de deseados de lo comprado dejan de notificarse.
            SeguimientoLibro::where('clienteId', $clienteId)
                ->whereIn('libroId', $factura->detalles->pluck('libroId'))
                ->update([
                    'estadoNotificacionId' => EstadoNotificacion::idDe(EstadoNotificacion::COMPRADO),
                    'actualizadoPor' => auth()->id(),
                    'fechaActualizacion' => now(),
                ]);

            return $this->cargar($factura);
        });
    }

    public function anular(int $facturaId, string $motivo): Factura
    {
        return DB::transaction(function () use ($facturaId, $motivo) {
            $factura = Factura::with(['estado', 'orden'])->lockForUpdate()->findOrFail($facturaId);
            $this->exigirEstado($factura, [EstadoFactura::EMITIDA, EstadoFactura::PAGADA], 'La factura ya está anulada.');

            $orden = OrdenVenta::lockForUpdate()->findOrFail($factura->ordenVentaId);
            $this->ordenes->cancelarPorAnulacion($orden);

            $this->licencias->revocarDeFactura($factura);

            $factura->estadoFacturaId = EstadoFactura::idDe(EstadoFactura::ANULADA);
            $factura->fechaAnulacion = now();
            $factura->motivoAnulacion = $motivo;
            $factura->save();

            return $this->cargar($factura);
        });
    }

    /**
     * Borrado suave desde cualquier estado. Si la factura seguía vigente, se anula antes:
     * su orden queda cancelada, vuelven las existencias y se revocan las licencias.
     */
    public function eliminar(int $facturaId): void
    {
        DB::transaction(function () use ($facturaId) {
            $factura = Factura::with('estado')->lockForUpdate()->findOrFail($facturaId);

            if ($factura->estado->codigo !== EstadoFactura::ANULADA) {
                $orden = OrdenVenta::lockForUpdate()->findOrFail($factura->ordenVentaId);
                $this->ordenes->deshacer($orden);
                $this->ordenes->anularParaEliminar($factura, 'Anulada al eliminarla.');
            }

            if ($factura->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la factura.');
            }
        });
    }

    /** @param  array<int, string>  $permitidos */
    private function exigirEstado(Factura $factura, array $permitidos, string $mensaje): void
    {
        if (! in_array($factura->estado->codigo, $permitidos, true)) {
            throw ValidationException::withMessages(['estado' => $mensaje]);
        }
    }

    private function cargar(Factura $factura): Factura
    {
        return $factura->fresh(['orden.cliente', 'estado', 'metodoPago', 'detalles.modalidad', 'licencias.estado']);
    }

    /** Lo digital se paga solo con tarjeta: la licencia de lectura se activa al cobrar. */
    private function exigirTarjetaSiDigital(OrdenVenta $orden, int $metodoPagoId): void
    {
        if ($orden->tieneDigitales() && $metodoPagoId !== MetodoPago::idDe(MetodoPago::TARJETA)) {
            throw ValidationException::withMessages(['metodoPagoId' => 'Los libros digitales solo se pueden pagar con tarjeta.']);
        }
    }
}
