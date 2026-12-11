<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Factura;
use App\Models\LicenciaLectura;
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
 *           como COMPRADO el seguimiento (favorito o lista de espera) del cliente.
 *   EMITIDA | PAGADA -> ANULADA: exige motivo, revoca las licencias y cancela la
 *           orden devolviendo las existencias.
 * Los montos nunca se editan: para corregirlos se anula y se emite otra factura.
 */
class FacturaService
{
    public function __construct(
        private NumeracionService $numeracion,
        private OrdenVentaService $ordenes,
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

            $factura->metodoPagoId = $datos['metodoPagoId'];
            $factura->rtnIdentidadCliente = $datos['rtnIdentidadCliente'] ?? null ?: null;
            $factura->save();

            return $this->cargar($factura);
        });
    }

    public function pagar(int $facturaId): Factura
    {
        return DB::transaction(function () use ($facturaId) {
            $factura = Factura::with(['estado', 'orden', 'detalles.modalidad'])->lockForUpdate()->findOrFail($facturaId);
            $this->exigirEstado($factura, [EstadoFactura::EMITIDA], 'Solo se puede pagar una factura emitida.');

            $factura->estadoFacturaId = EstadoFactura::idDe(EstadoFactura::PAGADA);
            $factura->fechaPago = now();
            $factura->save();

            $clienteId = $factura->orden->clienteId;
            $activa = EstadoLicencia::idDe(EstadoLicencia::ACTIVA);

            foreach ($factura->detalles as $detalle) {
                if ($detalle->modalidad->codigo !== ModalidadLibro::DIGITAL) {
                    continue;
                }
                // Una licencia por cliente y libro: si ya existió (revocada o eliminada) se reactiva.
                $licencia = LicenciaLectura::withTrashed()
                    ->where('clienteId', $clienteId)->where('libroId', $detalle->libroId)
                    ->lockForUpdate()->first();

                if ($licencia === null) {
                    $licencia = new LicenciaLectura([
                        'clienteId' => $clienteId,
                        'libroId' => $detalle->libroId,
                        'paginaActual' => 0,
                        'porcentajeAvance' => 0,
                    ]);
                    $licencia->codigoLicencia = $this->numeracion->siguiente(SecuenciaDocumento::LICENCIAS);
                } elseif ($licencia->estadoLicenciaId === $activa && ! $licencia->trashed()) {
                    continue; // ya puede leerlo
                } elseif ($licencia->trashed()) {
                    $licencia->restore();
                }

                $licencia->facturaId = $factura->facturaId;
                $licencia->fechaActivacion = now();
                $licencia->fechaRevocacion = null;
                $licencia->estadoLicenciaId = $activa;
                $licencia->save();
            }

            // Favoritos y lista de espera de lo comprado dejan de notificarse.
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

            $factura->licencias()
                ->where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
                ->get()
                ->each(function (LicenciaLectura $licencia) {
                    $licencia->estadoLicenciaId = EstadoLicencia::idDe(EstadoLicencia::REVOCADA);
                    $licencia->fechaRevocacion = now();
                    $licencia->save();
                });

            $factura->estadoFacturaId = EstadoFactura::idDe(EstadoFactura::ANULADA);
            $factura->fechaAnulacion = now();
            $factura->motivoAnulacion = $motivo;
            $factura->save();

            return $this->cargar($factura);
        });
    }

    /** Borrado suave: solo facturas anuladas (las vigentes son documentos fiscales). */
    public function eliminar(int $facturaId): void
    {
        DB::transaction(function () use ($facturaId) {
            $factura = Factura::with('estado')->lockForUpdate()->findOrFail($facturaId);
            $this->exigirEstado($factura, [EstadoFactura::ANULADA], 'Solo se pueden eliminar facturas anuladas.');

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
}
