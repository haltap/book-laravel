<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Factura;
use App\Models\LicenciaLectura;
use App\Models\SecuenciaDocumento;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de las licencias de lectura digital (web, API y facturación).
 *
 * Una licencia por cliente y libro. Nace ACTIVA al pagar una factura con la línea
 * digital del libro; si ya existió (revocada o eliminada) se reactiva.
 *   ACTIVA   -> REVOCADA: retira el acceso al lector.
 *   REVOCADA -> ACTIVA: solo si la factura que la originó sigue PAGADA.
 * Solo se elimina (borrado suave) una licencia revocada. Leer exige licencia
 * ACTIVA y factura PAGADA; cada lectura registra el último acceso.
 */
class LicenciaService
{
    public function __construct(private NumeracionService $numeracion) {}

    /**
     * Otorga la licencia de una compra pagada que no la tiene (por ejemplo, porque
     * se eliminó). Exige factura PAGADA con línea digital de ese libro.
     *
     * @param  array{facturaId: int, libroId: int}  $datos
     */
    public function otorgar(array $datos): LicenciaLectura
    {
        return DB::transaction(function () use ($datos) {
            $factura = Factura::with(['estado', 'orden', 'detalles.modalidad'])->lockForUpdate()->findOrFail($datos['facturaId']);
            if ($factura->estado->codigo !== EstadoFactura::PAGADA) {
                throw ValidationException::withMessages(['facturaId' => 'La factura debe estar pagada para otorgar la licencia.']);
            }
            $compro = $factura->detalles->contains(fn ($d) => (int) $d->libroId === (int) $datos['libroId']
                && $d->modalidad->codigo === ModalidadLibro::DIGITAL);
            if (! $compro) {
                throw ValidationException::withMessages(['libroId' => 'Esa factura no incluye el libro en modalidad digital.']);
            }

            $licencia = $this->activar($factura, (int) $datos['libroId']);
            if ($licencia === null) {
                throw ValidationException::withMessages(['libroId' => 'El cliente ya tiene una licencia activa de ese libro.']);
            }

            return $this->cargar($licencia);
        });
    }

    /**
     * Crea o reactiva la licencia del cliente de la factura. Devuelve null si ya
     * estaba activa. Debe llamarse dentro de una transacción.
     */
    public function activar(Factura $factura, int $libroId): ?LicenciaLectura
    {
        $clienteId = $factura->orden->clienteId;
        $activa = EstadoLicencia::idDe(EstadoLicencia::ACTIVA);

        $licencia = LicenciaLectura::withTrashed()
            ->where('clienteId', $clienteId)->where('libroId', $libroId)
            ->lockForUpdate()->first();

        if ($licencia === null) {
            $licencia = new LicenciaLectura([
                'clienteId' => $clienteId,
                'libroId' => $libroId,
                'paginaActual' => 0,
                'porcentajeAvance' => 0,
            ]);
            $licencia->codigoLicencia = $this->numeracion->siguiente(SecuenciaDocumento::LICENCIAS);
        } elseif ($licencia->estadoLicenciaId === $activa && ! $licencia->trashed()) {
            return null;
        } elseif ($licencia->trashed()) {
            $licencia->restore();
        }

        $licencia->facturaId = $factura->facturaId;
        $licencia->fechaActivacion = now();
        $licencia->fechaRevocacion = null;
        $licencia->estadoLicenciaId = $activa;
        $licencia->save();

        return $licencia;
    }

    /** Revoca las licencias activas de una factura anulada (dentro de su transacción). */
    public function revocarDeFactura(Factura $factura): void
    {
        $factura->licencias()
            ->where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->lockForUpdate()->get()
            ->each(fn (LicenciaLectura $licencia) => $this->marcarRevocada($licencia));
    }

    /** @param  array{paginaActual: int, porcentajeAvance: float|string}  $datos */
    public function actualizarAvance(int $id, array $datos): LicenciaLectura
    {
        return DB::transaction(function () use ($id, $datos) {
            $licencia = LicenciaLectura::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($licencia, EstadoLicencia::ACTIVA, 'Solo se registra avance en una licencia activa.');

            $licencia->paginaActual = $datos['paginaActual'];
            $licencia->porcentajeAvance = $datos['porcentajeAvance'];
            $licencia->fechaUltimoAcceso = now();
            $licencia->save();

            return $this->cargar($licencia);
        });
    }

    public function revocar(int $id): LicenciaLectura
    {
        return DB::transaction(function () use ($id) {
            $licencia = LicenciaLectura::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($licencia, EstadoLicencia::ACTIVA, 'La licencia ya está revocada.');
            $this->marcarRevocada($licencia);

            return $this->cargar($licencia);
        });
    }

    public function reactivar(int $id): LicenciaLectura
    {
        return DB::transaction(function () use ($id) {
            $licencia = LicenciaLectura::with(['estado', 'factura.estado'])->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($licencia, EstadoLicencia::REVOCADA, 'La licencia ya está activa.');
            if ($licencia->factura->estado->codigo !== EstadoFactura::PAGADA) {
                throw ValidationException::withMessages([
                    'estado' => "No se puede reactivar: la factura {$licencia->factura->numeroFactura} no está pagada.",
                ]);
            }

            $licencia->estadoLicenciaId = EstadoLicencia::idDe(EstadoLicencia::ACTIVA);
            $licencia->fechaRevocacion = null;
            $licencia->save();

            return $this->cargar($licencia);
        });
    }

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $licencia = LicenciaLectura::with('estado')->lockForUpdate()->findOrFail($id);
            $this->exigirEstado($licencia, EstadoLicencia::REVOCADA, 'Solo se elimina una licencia revocada.');

            if ($licencia->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar la licencia.');
            }
        });
    }

    /**
     * Verifica en el servidor que el cliente puede leer (licencia ACTIVA y factura
     * PAGADA) y registra el acceso. 403 si no.
     */
    public function registrarAcceso(int $id): LicenciaLectura
    {
        return DB::transaction(function () use ($id) {
            $licencia = LicenciaLectura::with(['estado', 'factura.estado'])->lockForUpdate()->findOrFail($id);
            if (! $this->puedeLeer($licencia)) {
                throw new AuthorizationException('La licencia no permite leer este libro: está revocada o la factura no está pagada.');
            }

            $licencia->fechaUltimoAcceso = now();
            $licencia->save();

            return $this->cargar($licencia);
        });
    }

    public function puedeLeer(LicenciaLectura $licencia): bool
    {
        return $licencia->estado->codigo === EstadoLicencia::ACTIVA
            && $licencia->factura?->estado->codigo === EstadoFactura::PAGADA;
    }

    private function marcarRevocada(LicenciaLectura $licencia): void
    {
        $licencia->estadoLicenciaId = EstadoLicencia::idDe(EstadoLicencia::REVOCADA);
        $licencia->fechaRevocacion = now();
        $licencia->save();
    }

    private function exigirEstado(LicenciaLectura $licencia, string $permitido, string $mensaje): void
    {
        if ($licencia->estado->codigo !== $permitido) {
            throw ValidationException::withMessages(['estado' => $mensaje]);
        }
    }

    private function cargar(LicenciaLectura $licencia): LicenciaLectura
    {
        return $licencia->fresh(['cliente', 'libro.formato', 'factura.estado', 'estado']);
    }
}
