<?php

namespace App\Http\Requests;

use App\Support\Busqueda;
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

    /** Pares «desde / hasta» que usan los listados. */
    private const FECHAS = [['fecha_desde', 'fecha_hasta'], ['desde', 'hasta']];

    /**
     * La búsqueda llega normalizada (sin espacios de más) y, si «desde» es posterior a «hasta»,
     * se intercambian en lugar de devolver un error: el resultado es el rango que se quiso decir.
     */
    protected function prepareForValidation(): void
    {
        $ajustes = [];
        if ($this->has('q')) {
            $ajustes['q'] = Busqueda::normalizar($this->input('q'));
        }
        foreach (self::FECHAS as [$desde, $hasta]) {
            $a = strtotime((string) $this->input($desde));
            $b = strtotime((string) $this->input($hasta));
            if ($a && $b && $a > $b) {
                $ajustes[$desde] = $this->input($hasta);
                $ajustes[$hasta] = $this->input($desde);
            }
        }
        $this->merge($ajustes);
    }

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
