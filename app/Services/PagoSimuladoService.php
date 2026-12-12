<?php

namespace App\Services;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Factura;
use App\Models\OrdenVenta;
use App\Models\PagoSimulado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Pago con tarjeta de prueba: no hay cobro real ni pasarela. Un pago aprobado confirma
 * la orden, emite la factura y la paga (lo que activa las licencias digitales);
 * uno rechazado solo deja el intento registrado y el pedido sigue pendiente.
 */
class PagoSimuladoService
{
    /** Tarjetas de prueba que se rechazan, con el motivo que se muestra. */
    public const RECHAZOS = [
        '4000000000000002' => 'Tarjeta rechazada por el banco emisor.',
        '4000000000009995' => 'Fondos insuficientes.',
        '4000000000000069' => 'Tarjeta vencida según el banco.',
    ];

    public function __construct(private OrdenVentaService $ordenes, private FacturaService $facturas) {}

    /** @param string $numero solo dígitos, ya validado (longitud y Luhn) */
    public function pagar(OrdenVenta $orden, string $numero): PagoSimulado
    {
        $orden->loadMissing('estado');
        if ($orden->estado->codigo !== EstadoOrden::PENDIENTE) {
            throw ValidationException::withMessages(['pago' => 'Este pedido ya no está pendiente de pago.']);
        }

        $datos = [
            'ordenVentaId' => $orden->ordenVentaId,
            'marca' => $this->marca($numero),
            'ultimosCuatro' => substr($numero, -4),
            'referencia' => 'SIM-'.Str::upper(Str::random(10)),
            'monto' => round((float) $orden->montoTotal * (1 + Factura::TASA_ISV / 100), 2),
        ];

        if (isset(self::RECHAZOS[$numero])) {
            return PagoSimulado::create($datos + ['resultado' => PagoSimulado::RECHAZADO, 'motivo' => self::RECHAZOS[$numero]]);
        }

        return DB::transaction(function () use ($orden, $datos) {
            $this->ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::CONFIRMADA);
            $factura = $this->facturas->emitir(['ordenVentaId' => $orden->ordenVentaId, 'metodoPagoId' => MetodoPago::idDe(MetodoPago::TARJETA)]);
            $factura = $this->facturas->pagar($factura->facturaId);

            return PagoSimulado::create([
                ...$datos,
                'facturaId' => $factura->facturaId,
                'monto' => (float) $factura->total ?: $datos['monto'],
                'resultado' => PagoSimulado::APROBADO,
            ]);
        });
    }

    /**
     * Pago en efectivo al recibir: la orden queda CONFIRMADA (se reservan las existencias) y la factura
     * se emite y se marca pagada cuando el personal cobra. Una compra digital exige tarjeta, porque la
     * licencia de lectura se activa solo con la factura pagada.
     */
    public function confirmarEfectivo(OrdenVenta $orden): OrdenVenta
    {
        $orden->loadMissing(['estado', 'detalles.modalidad']);
        if ($orden->estado->codigo !== EstadoOrden::PENDIENTE) {
            throw ValidationException::withMessages(['pago' => 'Este pedido ya no está pendiente de pago.']);
        }
        if ($orden->detalles->contains(fn ($d) => $d->modalidad->codigo === ModalidadLibro::DIGITAL)) {
            throw ValidationException::withMessages(['metodo' => 'Los libros digitales se pagan con tarjeta: la licencia se activa al pagar.']);
        }

        return $this->ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::CONFIRMADA);
    }

    public function marca(string $numero): string
    {
        return match (true) {
            str_starts_with($numero, '4') => 'Visa',
            (bool) preg_match('/^(5[1-5]|2[2-7])/', $numero) => 'Mastercard',
            (bool) preg_match('/^3[47]/', $numero) => 'American Express',
            default => 'Tarjeta',
        };
    }
}
