<?php

namespace App\Services;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\DetalleFactura;
use Illuminate\Support\Collection;

/** Cifras del panel del administrador: solo cuentan las facturas pagadas, físicas y digitales. */
class ResumenVentas
{
    /** Ventas sin ISV de los últimos meses, separadas por modalidad. Incluye meses sin ventas. */
    public function porMes(int $meses = 6): Collection
    {
        $desde = now()->startOfMonth()->subMonths($meses - 1);
        $resumen = collect(range(0, $meses - 1))->mapWithKeys(function (int $i) use ($desde) {
            $mes = $desde->copy()->addMonths($i);

            return [$mes->format('Y-m') => [
                'etiqueta' => $mes->locale('es')->isoFormat('MMM YY'),
                'fisico' => 0.0,
                'digital' => 0.0,
            ]];
        });

        $this->pagadas()->whereHas('factura', fn ($q) => $q->where('fechaEmision', '>=', $desde))
            ->with('factura:facturaId,fechaEmision')->get()
            ->each(function (DetalleFactura $linea) use ($resumen) {
                $clave = $linea->factura->fechaEmision->format('Y-m');
                $tipo = $linea->modalidad->codigo === ModalidadLibro::DIGITAL ? 'digital' : 'fisico';
                if ($resumen->has($clave)) {
                    $fila = $resumen[$clave];
                    $fila[$tipo] += (float) $linea->subtotalLinea;
                    $resumen[$clave] = $fila;
                }
            });

        return $resumen->values();
    }

    /** Libros con más unidades vendidas (físicas más digitales). */
    public function masVendidos(int $limite = 5): Collection
    {
        return $this->pagadas()->get()
            ->groupBy('libroId')
            ->map(fn (Collection $lineas) => [
                'titulo' => $lineas->first()->tituloLibro,
                'unidades' => (int) $lineas->sum('cantidad'),
                'fisico' => (int) $lineas->filter(fn ($l) => $l->modalidad->codigo !== ModalidadLibro::DIGITAL)->sum('cantidad'),
                'digital' => (int) $lineas->filter(fn ($l) => $l->modalidad->codigo === ModalidadLibro::DIGITAL)->sum('cantidad'),
                'ingresos' => (float) $lineas->sum('subtotalLinea'),
            ])
            ->sortByDesc('unidades')->take($limite)->values();
    }

    private function pagadas()
    {
        return DetalleFactura::with('modalidad:modalidadLibroId,codigo')
            ->whereHas('factura.estado', fn ($q) => $q->where('codigo', EstadoFactura::PAGADA));
    }
}
