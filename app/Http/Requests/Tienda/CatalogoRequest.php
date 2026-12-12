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

    /** Tope del año de publicación: el siguiente al actual (preventas). */
    public static function anioMaximo(): int
    {
        return (int) date('Y') + 1;
    }

    /** Si «desde» supera a «hasta» se intercambian: es el rango que se quiso decir. */
    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();
        $desde = $this->input('anio_desde');
        $hasta = $this->input('anio_hasta');
        if (is_numeric($desde) && is_numeric($hasta) && (int) $desde > (int) $hasta) {
            $this->merge(['anio_desde' => $hasta, 'anio_hasta' => $desde]);
        }
    }

    protected function filtros(): array
    {
        return [
            'categoria' => ['nullable', 'integer', Rule::exists('categorias', 'categoriaId')],
            'formato' => ['nullable', Rule::in(array_keys(self::FORMATOS))],
            'disponibilidad' => ['nullable', Rule::in(array_keys(self::DISPONIBILIDAD))],
            'disponibles' => ['nullable', 'boolean'], // enlaces antiguos; equivale a disponibilidad=disponible
            'precio_min' => ['nullable', 'numeric', 'min:0', 'max:999999'],
            'precio_max' => ['nullable', 'numeric', 'min:0', 'max:999999', Rule::when($this->filled('precio_min'), 'gte:precio_min')],
            'anio' => ['nullable', 'integer', 'between:1400,'.self::anioMaximo()], // enlaces antiguos
            'anio_desde' => ['nullable', 'integer', 'between:1400,'.self::anioMaximo()],
            'anio_hasta' => ['nullable', 'integer', 'between:1400,'.self::anioMaximo()],
            'orden' => ['nullable', Rule::in(array_keys(self::ORDENES))],
        ];
    }

    public function messages(): array
    {
        return [
            'precio_max.gte' => 'El precio máximo no puede ser menor que el mínimo.',
            'anio_desde.between' => 'Escriba un año entre 1400 y '.self::anioMaximo().'.',
            'anio_hasta.between' => 'Escriba un año entre 1400 y '.self::anioMaximo().'.',
            'anio_desde.integer' => 'El año debe ser un número de 4 dígitos.',
            'anio_hasta.integer' => 'El año debe ser un número de 4 dígitos.',
        ];
    }
}
