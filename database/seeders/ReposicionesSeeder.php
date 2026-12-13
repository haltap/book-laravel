<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoRegistro;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Services\ReposicionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 16 entradas de inventario creadas con ReposicionService: confirmadas (suman
 * existencias), borradores y anuladas. «Centroamérica en el siglo XIX» queda
 * agotado con una entrada en borrador, lista para confirmarla en vivo y ver el
 * aviso a la lista de deseados. Determinista.
 */
class ReposicionesSeeder extends Seeder
{
    public const TOTAL = 16;

    public const LIBRO_EN_BORRADOR = 'Centroamérica en el siglo XIX';

    public function run(ReposicionService $servicio): void
    {
        $proveedores = Proveedor::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
            ->orderBy('proveedorId')->pluck('proveedorId')->all();
        // Libros físicos o híbridos; «Laravel paso a paso» se deja agotado a propósito.
        $libros = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))
            ->whereNotIn('titulo', ['Laravel paso a paso', self::LIBRO_EN_BORRADOR])
            ->orderBy('libroId')->get()->values();

        for ($n = 0; $n < self::TOTAL - 1; $n++) {
            $libro = $libros[($n * 5) % $libros->count()];
            $entrada = $servicio->crear([
                'proveedorId' => $proveedores[$n % count($proveedores)],
                'libroId' => $libro->libroId,
                'cantidadRecibida' => 4 + ($n * 3) % 17,
                'costoUnitario' => round($libro->precioVenta * 0.6, 2),
                'numeroDocumentoProveedor' => 'FP-'.str_pad((string) (1200 + $n * 7), 6, '0', STR_PAD_LEFT),
                'fechaRecepcion' => now()->subDays(85 - $n * 5)->startOfDay(),
            ]);

            match (true) {
                $n % 6 === 5 => null, // queda en borrador
                $n === 4 => $servicio->anular($entrada->reposicionInventarioId),
                default => $servicio->confirmar($entrada->reposicionInventarioId),
            };
            if ($n === 9) {
                $servicio->anular($entrada->reposicionInventarioId); // confirmada y luego anulada
            }
            if ($entrada->fresh()->fechaConfirmacion) {
                DB::table('reposicionesInventario')->where('reposicionInventarioId', $entrada->reposicionInventarioId)
                    ->update(['fechaConfirmacion' => now()->subDays(85 - $n * 5)->setTime(15, 0)]);
            }
        }

        // Libro agotado con su reposición pendiente de confirmar.
        $agotado = Libro::where('titulo', self::LIBRO_EN_BORRADOR)->firstOrFail();
        $servicio->crear([
            'proveedorId' => $proveedores[0],
            'libroId' => $agotado->libroId,
            'cantidadRecibida' => 10,
            'costoUnitario' => round($agotado->precioVenta * 0.6, 2),
            'numeroDocumentoProveedor' => 'FP-009999',
            'fechaRecepcion' => now()->startOfDay(),
        ]);
    }
}
