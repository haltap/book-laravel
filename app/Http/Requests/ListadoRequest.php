<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Contrato común de los listados: q (búsqueda), page y per_page.
 * Cada módulo agrega sus filtros en filtros().
 */
abstract class ListadoRequest extends FormRequest
{
    public const POR_PAGINA = [10, 15, 25, 50];

    public function authorize(): bool
    {
        // Todo usuario autenticado tiene acceso (no hay roles en este proyecto).
        return true;
    }

    /** @return array<string, mixed> */
    abstract protected function filtros(): array;

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', Rule::in(self::POR_PAGINA)],
            ...$this->filtros(),
        ];
    }
}
