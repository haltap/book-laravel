<?php

namespace App\Services;

use App\Mail\LibroDisponibleMail;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Libro;
use App\Models\ReposicionInventario;
use App\Models\SecuenciaDocumento;
use App\Models\SeguimientoLibro;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de las entradas de inventario (web y API).
 *
 *   BORRADOR   -> CONFIRMADA: suma las existencias físicas del libro y avisa por
 *                 correo a los clientes en lista de espera (EN_ESPERA, PENDIENTE).
 *   BORRADOR   -> ANULADA: sin efecto en existencias.
 *   CONFIRMADA -> ANULADA: resta lo que sumó, si todavía hay esas existencias.
 * Solo se edita un BORRADOR y solo se eliminan BORRADOR o ANULADA.
 */
class ReposicionService
{
    public function __construct(private NumeracionService $numeracion) {}

    /** @param  array<string, mixed>  $datos */
    public function crear(array $datos): ReposicionInventario
    {
        return DB::transaction(function () use ($datos) {
            $this->exigirLibroFisico((int) $datos['libroId']);

            $entrada = new ReposicionInventario([
                ...$this->campos($datos),
                'estadoReposicionId' => EstadoReposicion::idDe(EstadoReposicion::BORRADOR),
            ]);
            $entrada->numeroEntrada = $this->numeracion->siguiente(SecuenciaDocumento::REPOSICIONES);
            $entrada->save();

            return $this->cargar($entrada);
        });
    }

    /** @param  array<string, mixed>  $datos */
    public function actualizar(int $id, array $datos): ReposicionInventario
    {
        return DB::transaction(function () use ($id, $datos) {
            $entrada = ReposicionInventario::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($entrada, [EstadoReposicion::BORRADOR], 'Solo se edita una entrada en borrador.');
            $this->exigirLibroFisico((int) $datos['libroId']);

            $entrada->fill($this->campos($datos))->save();

            return $this->cargar($entrada);
        });
    }

    /**
     * Confirma la entrada. Devuelve la entrada y cuántos clientes fueron avisados.
     *
     * @return array{0: ReposicionInventario, 1: int}
     */
    public function confirmar(int $id): array
    {
        $avisos = DB::transaction(function () use ($id) {
            $entrada = ReposicionInventario::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($entrada, [EstadoReposicion::BORRADOR], 'Solo se confirma una entrada en borrador.');

            $libro = Libro::lockForUpdate()->findOrFail($entrada->libroId);
            $libro->existenciasFisicas += $entrada->cantidadRecibida;
            $libro->save();

            $entrada->estadoReposicionId = EstadoReposicion::idDe(EstadoReposicion::CONFIRMADA);
            $entrada->fechaConfirmacion = now();
            $entrada->save();

            // Lista de espera pendiente de ese libro: se marca como notificada.
            $seguimientos = SeguimientoLibro::with(['cliente', 'libro'])
                ->where('libroId', $libro->libroId)
                ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))
                ->where('estadoNotificacionId', EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE))
                ->lockForUpdate()
                ->get();
            foreach ($seguimientos as $seguimiento) {
                $seguimiento->estadoNotificacionId = EstadoNotificacion::idDe(EstadoNotificacion::NOTIFICADO);
                $seguimiento->fechaEnvioCorreo = now();
                $seguimiento->save();
            }

            return $seguimientos;
        });

        // Los correos salen después de confirmar la transacción: si el servidor de
        // correo falla, las existencias ya quedaron sumadas y se registra el error.
        foreach ($avisos as $seguimiento) {
            try {
                Mail::to($seguimiento->cliente->correo)->send(new LibroDisponibleMail($seguimiento));
            } catch (\Throwable $e) {
                Log::warning('No se pudo enviar el aviso de disponibilidad.', [
                    'seguimiento' => $seguimiento->codigoSolicitud,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return [$this->cargar(ReposicionInventario::findOrFail($id)), $avisos->count()];
    }

    public function anular(int $id): ReposicionInventario
    {
        return DB::transaction(function () use ($id) {
            $entrada = ReposicionInventario::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($entrada, [EstadoReposicion::BORRADOR, EstadoReposicion::CONFIRMADA], 'La entrada ya está anulada.');

            if ($entrada->estado->codigo === EstadoReposicion::CONFIRMADA) {
                $libro = Libro::withTrashed()->lockForUpdate()->findOrFail($entrada->libroId);
                if ($libro->existenciasFisicas < $entrada->cantidadRecibida) {
                    throw ValidationException::withMessages([
                        'estado' => "No se puede anular: ya se vendieron ejemplares de «{$libro->titulo}» (quedan {$libro->existenciasFisicas} de {$entrada->cantidadRecibida}).",
                    ]);
                }
                $libro->existenciasFisicas -= $entrada->cantidadRecibida;
                $libro->save();
            }

            $entrada->estadoReposicionId = EstadoReposicion::idDe(EstadoReposicion::ANULADA);
            $entrada->save();

            return $this->cargar($entrada);
        });
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $entrada = ReposicionInventario::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($entrada, [EstadoReposicion::BORRADOR, EstadoReposicion::ANULADA], 'Solo se eliminan entradas en borrador o anuladas.');

            if ($entrada->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la entrada.');
            }
        });
    }

    /** @return array<string, mixed> */
    private function campos(array $datos): array
    {
        return [
            'proveedorId' => $datos['proveedorId'],
            'libroId' => $datos['libroId'],
            'cantidadRecibida' => $datos['cantidadRecibida'],
            'costoUnitario' => $datos['costoUnitario'],
            'numeroDocumentoProveedor' => $datos['numeroDocumentoProveedor'],
            'fechaRecepcion' => $datos['fechaRecepcion'],
        ];
    }

    private function exigirLibroFisico(int $libroId): void
    {
        $libro = Libro::with('formato')->findOrFail($libroId);
        if (! $libro->formato->permiteFisico) {
            throw ValidationException::withMessages([
                'libroId' => "«{$libro->titulo}» es solo digital: no tiene existencias físicas que reponer.",
            ]);
        }
    }

    /** @param  array<int, string>  $permitidos */
    private function exigirEstado(ReposicionInventario $entrada, array $permitidos, string $mensaje): void
    {
        if (! in_array($entrada->estado->codigo, $permitidos, true)) {
            throw ValidationException::withMessages(['estado' => $mensaje]);
        }
    }

    private function cargar(ReposicionInventario $entrada): ReposicionInventario
    {
        return $entrada->fresh(['proveedor', 'libro', 'estado']);
    }
}
