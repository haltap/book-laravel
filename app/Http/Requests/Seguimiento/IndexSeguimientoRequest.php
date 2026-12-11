<?php

namespace App\Http\Requests\Seguimiento;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use Illuminate\Validation\Rule;

class IndexSeguimientoRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'tipo' => ['nullable', Rule::exists(TipoSeguimiento::class, 'codigo')],
            'estado' => ['nullable', Rule::exists(EstadoNotificacion::class, 'codigo')],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
