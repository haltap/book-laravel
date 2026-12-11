<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Services\OrdenVentaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * 40 órdenes de demostración creadas con OrdenVentaService, así respetan las mismas
 * reglas que la pantalla: modalidad según formato, digitales con cantidad 1 y
 * existencias descontadas al confirmar. Determinista: mismos datos en cada ejecución.
 *
 * Los estados FACTURADA, ENVIADA y ENTREGADA los agrega el seeder de facturación.
 */
class OrdenesVentaSeeder extends Seeder
{
    public const TOTAL = 40;

    public function run(OrdenVentaService $servicio): void
    {
        $clientes = Cliente::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
            ->orderBy('clienteId')->pluck('clienteId')->all();
        $libros = Libro::with('formato')->orderBy('libroId')->get()->values();
        $fisica = ModalidadLibro::idDe(ModalidadLibro::FISICA);
        $digital = ModalidadLibro::idDe(ModalidadLibro::DIGITAL);

        for ($n = 0; $n < self::TOTAL; $n++) {
            $detalles = [];
            $usados = [];
            $lineas = 1 + ($n % 3);
            for ($k = 0; $k < $lineas; $k++) {
                $libro = $libros[($n * 7 + $k * 11) % $libros->count()];
                // Física si el formato lo permite (y hay existencias); si no, digital.
                $esFisica = $libro->formato->permiteFisico
                    && ($libro->existenciasFisicas > 0 || ! $libro->formato->permiteDigital);
                $modalidad = $esFisica ? $fisica : $digital;
                if (isset($usados[$libro->libroId.'-'.$modalidad])) {
                    continue;
                }
                $usados[$libro->libroId.'-'.$modalidad] = true;
                $detalles[] = [
                    'libroId' => $libro->libroId,
                    'modalidadLibroId' => $modalidad,
                    'cantidad' => $esFisica ? 1 + ($n + $k) % 2 : 1,
                ];
            }

            $orden = $servicio->crear([
                'clienteId' => $clientes[($n * 3) % count($clientes)],
                'detalles' => $detalles,
            ]);

            // Fechas repartidas en los últimos 90 días, sin tocar la auditoría.
            DB::table('ordenesVenta')->where('ordenVentaId', $orden->ordenVentaId)
                ->update(['fechaOrden' => now()->subDays(90 - $n * 2)->setTime(9 + $n % 8, ($n * 13) % 60)]);

            $destino = match (true) {
                $n % 5 === 0 => EstadoOrden::CANCELADA,
                $n % 5 === 1, $n % 5 === 2 => EstadoOrden::CONFIRMADA,
                default => null, // queda PENDIENTE
            };
            if ($destino === null) {
                continue;
            }
            try {
                $servicio->cambiarEstado($orden->ordenVentaId, $destino);
            } catch (ValidationException) {
                // Sin existencias suficientes: la orden queda pendiente, como en la vida real.
            }
        }
    }
}
