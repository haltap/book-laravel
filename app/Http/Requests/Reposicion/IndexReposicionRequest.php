<?php

namespace App\Http\Requests\Reposicion;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoReposicion;
use App\Queries\ReposicionQuery;
use Illuminate\Validation\Rule;

class IndexReposicionRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'estado' => ['nullable', Rule::exists(EstadoReposicion::class, 'codigo')],
            'proveedor' => ['nullable', 'integer', Rule::exists('proveedores', 'proveedorId')],
            'orden' => ['nullable', Rule::in(array_keys(ReposicionQuery::ORDENES))],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
