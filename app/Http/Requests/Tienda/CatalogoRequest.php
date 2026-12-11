<?php

namespace App\Http\Requests\Tienda;

use App\Http\Requests\ListadoRequest;
use Illuminate\Validation\Rule;

class CatalogoRequest extends ListadoRequest
{
    public const ORDENES = [
        'titulo' => 'Título A–Z',
        'relevancia' => 'Relevancia',
        'recientes' => 'Más recientes',
        'menor' => 'Menor precio',
        'mayor' => 'Mayor precio',
    ];

    public const FORMATOS = ['FISICO' => 'Físico', 'DIGITAL' => 'Digital'];

    public const DISPONIBILIDAD = ['disponible' => 'Disponible', 'agotado' => 'Agotado', 'biblioteca' => 'Ya en mi biblioteca'];

    protected function filtros(): array
    {
        return [
            'categoria' => ['nullable', 'integer', Rule::exists('categorias', 'categoriaId')],
            'formato' => ['nullable', Rule::in(array_keys(self::FORMATOS))],
            'disponibilidad' => ['nullable', Rule::in(array_keys(self::DISPONIBILIDAD))],
            'disponibles' => ['nullable', 'boolean'], // enlaces antiguos; equivale a disponibilidad=disponible
            'precio_min' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'precio_max' => ['nullable', 'numeric', 'min:0', 'max:999999', Rule::when($this->filled('precio_min'), 'gte:precio_min')],
            'anio' => ['nullable', 'integer', 'between:1400,2100'],
            'orden' => ['nullable', Rule::in(array_keys(self::ORDENES))],
        ];
    }

    public function messages(): array
    {
        return ['precio_max.gte' => 'El precio máximo no puede ser menor que el mínimo.'];
    }
}
