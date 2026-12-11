<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\LicenciaLectura;
use App\Models\OrdenVenta;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Qué libros digitales tiene o está comprando un cliente. Una edición digital se
 * compra una sola vez: ni si ya es suya ni si hay un pedido sin pagar.
 */
class ComprasDigitales
{
    /** @return Collection<int, int> libroId => licenciaLecturaId que se puede leer */
    public function propias(int $clienteId): Collection
    {
        return LicenciaLectura::where('clienteId', $clienteId)
            ->where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->whereHas('factura', fn ($f) => $f->where('estadoFacturaId', EstadoFactura::idDe(EstadoFactura::PAGADA)))
            ->pluck('licenciaLecturaId', 'libroId');
    }

    /** Pedidos digitales todavía sin pagar. @return Collection<int, OrdenVenta> libroId => orden */
    public function enCurso(int $clienteId): Collection
    {
        $digital = ModalidadLibro::idDe(ModalidadLibro::DIGITAL);
        $abiertos = array_map(EstadoOrden::idDe(...), [EstadoOrden::PENDIENTE, EstadoOrden::CONFIRMADA, EstadoOrden::FACTURADA]);

        return OrdenVenta::with(['detalles.libro.autores'])
            ->where('clienteId', $clienteId)
            ->whereIn('estadoOrdenId', $abiertos)
            ->whereDoesntHave('facturas', fn ($f) => $f->where('estadoFacturaId', EstadoFactura::idDe(EstadoFactura::PAGADA)))
            ->get()
            ->flatMap(fn (OrdenVenta $orden) => $orden->detalles
                ->where('modalidadLibroId', $digital)
                ->map(fn ($detalle) => ['libroId' => $detalle->libroId, 'orden' => $orden]))
            ->pluck('orden', 'libroId');
    }

    /**
     * Estado para pintar la tienda. Vacío para visitantes y personal.
     *
     * @return array{propias: Collection<int, int>, enCurso: Collection<int, OrdenVenta>}
     */
    public function de(?User $usuario): array
    {
        $clienteId = $usuario && ! $usuario->esAdmin() ? $usuario->clienteId : null;

        return $clienteId === null
            ? ['propias' => collect(), 'enCurso' => collect()]
            : ['propias' => $this->propias($clienteId), 'enCurso' => $this->enCurso($clienteId)];
    }
}
