<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\MetodoPago;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Services\FacturaService;
use App\Services\LicenciaService;
use App\Services\OrdenVentaService;
use App\Support\PdfMuestra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Licencias de lectura de demostración, creadas por el mismo camino que en la
 * pantalla: órdenes digitales confirmadas, facturadas y pagadas. Después reparte
 * el avance de lectura, revoca dos licencias y elimina una (su compra queda
 * disponible en «Nueva licencia»). Genera los PDF de muestra de los libros
 * digitales en storage/app/private (disco local, nunca público). Determinista.
 */
class LicenciasSeeder extends Seeder
{
    public const COMPRAS = 8;

    public function run(OrdenVentaService $ordenes, FacturaService $facturas, LicenciaService $licencias): void
    {
        $this->generarArchivos();

        $clientes = Cliente::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
            ->orderBy('clienteId')->pluck('clienteId')->all();
        $libros = Libro::whereHas('formato', fn ($q) => $q->where('permiteDigital', true))
            ->orderBy('libroId')->pluck('libroId')->all();
        $digital = ModalidadLibro::idDe(ModalidadLibro::DIGITAL);
        $tarjeta = MetodoPago::idDe(MetodoPago::TARJETA);

        for ($n = 0; $n < self::COMPRAS; $n++) {
            $elegidos = array_unique([$libros[($n * 3) % count($libros)], $libros[($n * 3 + 7) % count($libros)]]);
            $orden = $ordenes->crear([
                'clienteId' => $clientes[($n * 2 + 1) % count($clientes)],
                'detalles' => array_map(fn ($id) => ['libroId' => $id, 'modalidadLibroId' => $digital, 'cantidad' => 1], array_values($elegidos)),
            ]);
            $fecha = now()->subDays(40 - $n * 4)->setTime(10, 0);
            DB::table('ordenesVenta')->where('ordenVentaId', $orden->ordenVentaId)->update(['fechaOrden' => $fecha]);

            $ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::CONFIRMADA);
            $factura = $facturas->emitir(['ordenVentaId' => $orden->ordenVentaId, 'metodoPagoId' => $tarjeta]);
            $facturas->pagar($factura->facturaId, (float) $factura->total);
            if ($n % 2 === 0) {
                $ordenes->cambiarEstado($orden->ordenVentaId, EstadoOrden::ENTREGADA);
            }

            DB::table('facturas')->where('facturaId', $factura->facturaId)
                ->update(['fechaEmision' => $fecha, 'fechaPago' => $fecha->copy()->addMinutes(20)]);
            DB::table('licenciasLectura')->where('facturaId', $factura->facturaId)
                ->update(['fechaActivacion' => $fecha->copy()->addMinutes(20)]);
        }

        // Avance de lectura variado: sin iniciar, en progreso y terminadas.
        $todas = LicenciaLectura::orderBy('licenciaLecturaId')->get();
        foreach ($todas as $i => $licencia) {
            $porcentaje = [0, 12.5, 37, 64.25, 100, 8, 0, 91.5, 45][$i % 9];
            if ($porcentaje > 0) {
                $licencias->actualizarAvance($licencia->licenciaLecturaId, [
                    'paginaActual' => (int) round($porcentaje * 2.4),
                    'porcentajeAvance' => $porcentaje,
                ]);
                DB::table('licenciasLectura')->where('licenciaLecturaId', $licencia->licenciaLecturaId)
                    ->update(['fechaUltimoAcceso' => $licencia->fechaActivacion->copy()->addDays(1 + $i % 5)]);
            }
        }

        // Dos revocadas; la última además eliminada, para otorgarla de nuevo en vivo.
        $licencias->revocar($todas[3]->licenciaLecturaId);
        $licencias->revocar($todas[10]->licenciaLecturaId);
        $licencias->eliminar($todas[10]->licenciaLecturaId);
    }

    /** PDF de muestra por cada libro digital o híbrido que todavía no lo tenga. */
    private function generarArchivos(): void
    {
        $disco = Storage::disk('local');
        Libro::with('categoria')->whereNotNull('rutaArchivoDigital')->get()
            ->reject(fn (Libro $libro) => $disco->exists($libro->rutaArchivoDigital))
            ->each(fn (Libro $libro) => $disco->put(
                $libro->rutaArchivoDigital,
                PdfMuestra::generar($libro->titulo, $libro->categoria->nombre ?? 'Literatura', 8)
            ));
    }
}
