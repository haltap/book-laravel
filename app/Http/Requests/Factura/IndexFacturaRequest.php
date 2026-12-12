<?php

namespace App\Http\Requests\Factura;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\MetodoPago;
use App\Queries\FacturaQuery;
use Illuminate\Validation\Rule;

class IndexFacturaRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'estado' => ['nullable', Rule::exists(EstadoFactura::class, 'codigo')],
            'metodo_pago' => ['nullable', Rule::exists(MetodoPago::class, 'codigo')],
            'orden' => ['nullable', Rule::in(array_keys(FacturaQuery::ORDENES))],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }

    public function attributes(): array
    {
        return ['metodo_pago' => 'método de pago'];
    }
}
