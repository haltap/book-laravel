<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\OrdenVenta;
use App\Services\FacturaService;
use App\Services\OrdenVentaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Factura las órdenes confirmadas de OrdenesVentaSeeder con FacturaService, así
 * pasan por las mismas reglas que la pantalla. Deja facturas emitidas, pagadas
 * (con licencias de lectura) y una anulada, y órdenes enviadas y entregadas.
 * Determinista: depende solo del orden de las órdenes.
 */
class FacturasSeeder extends Seeder
{
    public function run(FacturaService $facturas, OrdenVentaService $ordenes): void
    {
        $metodos = [
            MetodoPago::idDe(MetodoPago::EFECTIVO),
            MetodoPago::idDe(MetodoPago::TARJETA),
            MetodoPago::idDe(MetodoPago::TRANSFERENCIA),
        ];

        $confirmadas = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', EstadoOrden::CONFIRMADA))
            ->orderBy('ordenVentaId')->get();

        foreach ($confirmadas as $n => $orden) {
            // La última confirmada queda sin facturar para probar la emisión en vivo.
            if ($n === $confirmadas->count() - 1) {
                break;
            }

            $factura = $facturas->emitir([
                'ordenVentaId' => $orden->ordenVentaId,
                'metodoPagoId' => $orden->tieneDigitales() ? MetodoPago::idDe(MetodoPago::TARJETA) : $metodos[$n % 3],
                'descuento' => $n % 4 === 0 ? 50 : 0,
            ]);
            $emision = $orden->fechaOrden->copy()->addDay();
            DB::table('facturas')->where('facturaId', $factura->facturaId)->update(['fechaEmision' => $emision]);

            if ($n % 5 === 4) {
                continue; // queda EMITIDA (pendiente de pago)
            }
            if ($n === 2) {
                $facturas->anular($factura->facturaId, 'Datos del cliente incorrectos; se emitirá una nueva factura.');

                continue;
            }

            $facturas->pagar($factura->facturaId, (float) $factura->total);
            DB::table('facturas')->where('facturaId', $factura->facturaId)->update(['fechaPago' => $emision->copy()->addHours(3)]);
            DB::table('licenciasLectura')->where('facturaId', $factura->facturaId)->update(['fechaActivacion' => $emision->copy()->addHours(3)]);

            match ($n % 3) {
                0 => $ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::ENTREGADA),
                1 => $ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::ENVIADA),
                default => null, // FACTURADA, lista para enviar
            };
        }
    }
}
