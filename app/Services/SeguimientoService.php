<?php

namespace App\Services;

use App\Mail\LibroDisponibleMail;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Libro;
use App\Models\SecuenciaDocumento;
use App\Models\SeguimientoLibro;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de favoritos y lista de deseados (web, API y reposición).
 *
 * Un seguimiento por cliente, libro y tipo. FAVORITO admite cualquier libro;
 * EN_ESPERA solo libros físicos agotados. Nace PENDIENTE; pasa a NOTIFICADO
 * cuando se envía el correo de disponibilidad (al confirmar una reposición o
 * con «Avisar ahora») y a COMPRADO cuando el cliente paga ese libro.
 */
class SeguimientoService
{
    public function __construct(private NumeracionService $numeracion) {}

    /** @param  array{clienteId: int, libroId: int, tipo: string}  $datos */
    public function crear(array $datos): SeguimientoLibro
    {
        return DB::transaction(function () use ($datos) {
            $tipoId = TipoSeguimiento::idDe($datos['tipo']);
            $this->exigirTipoPermitido((int) $datos['libroId'], $datos['tipo']);

            $seguimiento = SeguimientoLibro::withTrashed()
                ->where('clienteId', $datos['clienteId'])->where('libroId', $datos['libroId'])
                ->where('tipoSeguimientoId', $tipoId)->lockForUpdate()->first();

            if ($seguimiento !== null && ! $seguimiento->trashed()) {
                throw ValidationException::withMessages([
                    'libroId' => 'El cliente ya tiene ese libro en '.($datos['tipo'] === TipoSeguimiento::FAVORITO ? 'favoritos.' : 'lista de deseados.'),
                ]);
            }

            if ($seguimiento === null) {
                $seguimiento = new SeguimientoLibro([
                    'clienteId' => $datos['clienteId'],
                    'libroId' => $datos['libroId'],
                    'tipoSeguimientoId' => $tipoId,
                ]);
                $seguimiento->codigoSolicitud = $this->numeracion->siguiente(SecuenciaDocumento::SOLICITUDES);
            } else {
                $seguimiento->restore(); // se había quitado: vuelve con su mismo código
            }

            $seguimiento->estadoNotificacionId = EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE);
            $seguimiento->fechaRegistro = now();
            $seguimiento->fechaEnvioCorreo = null;
            $seguimiento->save();

            return $this->cargar($seguimiento);
        });
    }

    /**
     * Cambia el tipo (favorito <-> lista de deseados); el aviso vuelve a PENDIENTE.
     *
     * @param  array{tipo: string}  $datos
     */
    public function actualizar(int $id, array $datos): SeguimientoLibro
    {
        return DB::transaction(function () use ($id, $datos) {
            $seguimiento = SeguimientoLibro::with('tipo')->lockForUpdate()->findOrFail($id);
            if ($seguimiento->tipo->codigo === $datos['tipo']) {
                return $this->cargar($seguimiento);
            }
            $this->exigirTipoPermitido($seguimiento->libroId, $datos['tipo']);

            $tipoId = TipoSeguimiento::idDe($datos['tipo']);
            $existe = SeguimientoLibro::withTrashed()->where('clienteId', $seguimiento->clienteId)
                ->where('libroId', $seguimiento->libroId)->where('tipoSeguimientoId', $tipoId)->exists();
            if ($existe) {
                throw ValidationException::withMessages(['tipo' => 'El cliente ya tiene otra solicitud de ese tipo para este libro.']);
            }

            $seguimiento->tipoSeguimientoId = $tipoId;
            $seguimiento->estadoNotificacionId = EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE);
            $seguimiento->fechaEnvioCorreo = null;
            $seguimiento->save();

            return $this->cargar($seguimiento);
        });
    }

    /** «Avisar ahora»: solo lista de deseados PENDIENTE de un libro que ya tiene existencias. */
    public function avisar(int $id): SeguimientoLibro
    {
        $seguimiento = DB::transaction(function () use ($id) {
            $seguimiento = SeguimientoLibro::with(['tipo', 'estadoNotificacion', 'libro', 'cliente'])->lockForUpdate()->findOrFail($id);
            if ($seguimiento->tipo->codigo !== TipoSeguimiento::EN_ESPERA || $seguimiento->estadoNotificacion->codigo !== EstadoNotificacion::PENDIENTE) {
                throw ValidationException::withMessages(['estado' => 'Solo se avisa a una solicitud de lista de deseados pendiente.']);
            }
            if ($seguimiento->libro->existenciasFisicas < 1) {
                throw ValidationException::withMessages(['estado' => "«{$seguimiento->libro->titulo}» sigue agotado: se avisará al confirmar una reposición."]);
            }
            $this->marcarNotificados(new Collection([$seguimiento]));

            return $seguimiento;
        });
        $this->enviarAvisos(new Collection([$seguimiento]));

        return $this->cargar($seguimiento);
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $seguimiento = SeguimientoLibro::lockForUpdate()->findOrFail($id);
            if ($seguimiento->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la solicitud.');
            }
        });
    }

    /**
     * Lista de deseados PENDIENTE del libro, marcada como NOTIFICADO. Debe llamarse
     * dentro de la transacción que sumó las existencias; los correos se envían
     * después con enviarAvisos().
     */
    public function prepararAvisos(int $libroId): Collection
    {
        $seguimientos = SeguimientoLibro::with(['cliente', 'libro'])
            ->where('libroId', $libroId)
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))
            ->where('estadoNotificacionId', EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE))
            ->lockForUpdate()
            ->get();
        $this->marcarNotificados($seguimientos);

        return $seguimientos;
    }

    /** Envía los correos fuera de la transacción; un fallo del correo solo se registra. */
    public function enviarAvisos(Collection $seguimientos): void
    {
        foreach ($seguimientos as $seguimiento) {
            try {
                Mail::to($seguimiento->cliente->correo)->send(new LibroDisponibleMail($seguimiento));
            } catch (\Throwable $e) {
                Log::warning('No se pudo enviar el aviso de disponibilidad.', [
                    'seguimiento' => $seguimiento->codigoSolicitud,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function marcarNotificados(Collection $seguimientos): void
    {
        foreach ($seguimientos as $seguimiento) {
            $seguimiento->estadoNotificacionId = EstadoNotificacion::idDe(EstadoNotificacion::NOTIFICADO);
            $seguimiento->fechaEnvioCorreo = now();
            $seguimiento->save();
        }
    }

    private function exigirTipoPermitido(int $libroId, string $tipo): void
    {
        if ($tipo !== TipoSeguimiento::EN_ESPERA) {
            return;
        }
        $libro = Libro::with('formato')->findOrFail($libroId);
        if (! $libro->formato->permiteFisico) {
            throw ValidationException::withMessages(['tipo' => "«{$libro->titulo}» es solo digital: siempre está disponible, guárdelo como favorito."]);
        }
        if ($libro->existenciasFisicas > 0) {
            throw ValidationException::withMessages(['tipo' => "«{$libro->titulo}» tiene {$libro->existenciasFisicas} ".($libro->existenciasFisicas === 1 ? 'ejemplar' : 'ejemplares').': no hace falta lista de deseados.']);
        }
    }

    private function cargar(SeguimientoLibro $seguimiento): SeguimientoLibro
    {
        return $seguimiento->fresh(['cliente', 'libro', 'tipo', 'estadoNotificacion']);
    }
}
