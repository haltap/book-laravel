<?php

namespace App\Http\Requests\Licencia;

use Illuminate\Foundation\Http\FormRequest;

/** Avance de lectura: página actual y porcentaje leído (0 a 100). */
class AvanceLicenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'paginaActual' => ['required', 'integer', 'min:0', 'max:100000'],
            'porcentajeAvance' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
        ];
    }

    public function attributes(): array
    {
        return ['paginaActual' => 'página actual', 'porcentajeAvance' => 'porcentaje de avance'];
    }
}
