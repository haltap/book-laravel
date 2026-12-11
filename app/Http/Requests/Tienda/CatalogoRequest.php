<?php

namespace App\Http\Requests\Tienda;

use App\Http\Requests\ListadoRequest;
use Illuminate\Validation\Rule;

class CatalogoRequest extends ListadoRequest
{
    public const ORDENES = ['titulo' => 'Título A–Z', 'menor' => 'Menor precio', 'mayor' => 'Mayor precio'];

    protected function filtros(): array
    {
        return [
            'categoria' => ['nullable', 'integer', Rule::exists('categorias', 'categoriaId')],
            'disponibles' => ['nullable', 'boolean'],
            'orden' => ['nullable', Rule::in(array_keys(self::ORDENES))],
        ];
    }
}
