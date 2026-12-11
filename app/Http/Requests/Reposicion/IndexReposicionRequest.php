<?php

namespace App\Http\Requests\Reposicion;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoReposicion;
use Illuminate\Validation\Rule;

class IndexReposicionRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'estado' => ['nullable', Rule::exists(EstadoReposicion::class, 'codigo')],
            'proveedor' => ['nullable', 'integer', Rule::exists('proveedores', 'proveedorId')],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
