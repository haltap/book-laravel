<?php

namespace App\Http\Requests\OrdenVenta;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use Illuminate\Validation\Rule;

class IndexOrdenVentaRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'estado' => ['nullable', Rule::exists(EstadoOrden::class, 'codigo')],
            'modalidad' => ['nullable', Rule::exists(ModalidadLibro::class, 'codigo')],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }

    public function attributes(): array
    {
        return ['estado' => 'estado', 'modalidad' => 'modalidad'];
    }
}
