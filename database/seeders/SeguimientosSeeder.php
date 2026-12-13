<?php

namespace Database\Seeders;

use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\Proveedor;
use App\Services\ReposicionService;
use App\Services\SeguimientoService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Favoritos y lista de deseados creados con SeguimientoService:
 *  - favoritos repartidos entre clientes (dos ya comprados: COMPRADO);
 *  - lista de deseados de los libros físicos agotados;
 *  - «Introducción a la ciberseguridad» se repone y se confirma aquí mismo, así
 *    sus clientes en espera quedan NOTIFICADO por el camino real (correo al log).
 * «Centroamérica en el siglo XIX» queda con clientes esperando y su reposición en
 * borrador: al confirmarla en vivo se ve el aviso. Determinista.
 */
class SeguimientosSeeder extends Seeder
{
    public const LIBRO_REPUESTO = 'Introducción a la ciberseguridad';

    public function run(SeguimientoService $servicio, ReposicionService $reposiciones): void
    {
        $clientes = Cliente::where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))
            ->orderBy('clienteId')->pluck('clienteId')->all();
        $libros = Libro::orderBy('libroId')->pluck('libroId')->all();

        // Favoritos: 22 combinaciones distintas.
        for ($n = 0; $n < 22; $n++) {
            $this->registrar($servicio, $clientes[($n * 3) % count($clientes)], $libros[($n * 5 + 2) % count($libros)], TipoSeguimiento::FAVORITO, 60 - $n * 2);
        }

        // Dos favoritos de libros que el cliente ya compró (licencia activa).
        LicenciaLectura::where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->orderBy('licenciaLecturaId')->take(2)->get()
            ->each(function (LicenciaLectura $licencia) use ($servicio) {
                $id = $this->registrar($servicio, $licencia->clienteId, $licencia->libroId, TipoSeguimiento::FAVORITO, 50);
                DB::table('seguimientosLibro')->where('seguimientoLibroId', $id)
                    ->update(['estadoNotificacionId' => EstadoNotificacion::idDe(EstadoNotificacion::COMPRADO)]);
            });

        // Lista de deseados de los agotados, más clientes en los más pedidos.
        $agotados = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))
            ->where('existenciasFisicas', 0)->orderBy('libroId')->get();
        foreach ($agotados as $i => $libro) {
            $cuantos = match ($libro->titulo) {
                ReposicionesSeeder::LIBRO_EN_BORRADOR => 4,
                self::LIBRO_REPUESTO => 3,
                default => 2 - $i % 2,
            };
            for ($k = 0; $k < $cuantos; $k++) {
                $this->registrar($servicio, $clientes[($i * 7 + $k * 4 + 2) % count($clientes)], $libro->libroId, TipoSeguimiento::EN_ESPERA, 20 - $k * 3);
            }
        }

        // Reposición confirmada: avisa a la lista de deseados de ese libro.
        $repuesto = Libro::where('titulo', self::LIBRO_REPUESTO)->firstOrFail();
        $entrada = $reposiciones->crear([
            'proveedorId' => Proveedor::orderBy('proveedorId')->value('proveedorId'),
            'libroId' => $repuesto->libroId,
            'cantidadRecibida' => 6,
            'costoUnitario' => round($repuesto->precioVenta * 0.6, 2),
            'numeroDocumentoProveedor' => 'FP-010050',
            'fechaRecepcion' => now()->subDays(2)->startOfDay(),
        ]);
        $reposiciones->confirmar($entrada->reposicionInventarioId);
        DB::table('seguimientosLibro')->where('libroId', $repuesto->libroId)
            ->whereNotNull('fechaEnvioCorreo')->update(['fechaEnvioCorreo' => now()->subDays(2)->setTime(16, 30)]);
    }

    /** Crea el seguimiento y fija su fecha de registro; devuelve su id. */
    private function registrar(SeguimientoService $servicio, int $clienteId, int $libroId, string $tipo, int $diasAtras): ?int
    {
        $existe = DB::table('seguimientosLibro')->where(compact('clienteId', 'libroId'))
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe($tipo))->exists();
        if ($existe) {
            return null;
        }
        $seguimiento = $servicio->crear(['clienteId' => $clienteId, 'libroId' => $libroId, 'tipo' => $tipo]);
        DB::table('seguimientosLibro')->where('seguimientoLibroId', $seguimiento->seguimientoLibroId)
            ->update(['fechaRegistro' => now()->subDays($diasAtras)->setTime(11, 15)]);

        return $seguimiento->seguimientoLibroId;
    }
}
