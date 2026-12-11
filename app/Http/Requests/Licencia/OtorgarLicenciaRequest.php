<?php

namespace App\Http\Requests\Licencia;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Otorgar una licencia desde una compra pagada. La API envía facturaId y libroId;
 * el formulario web envía «compra» como «facturaId-libroId». Que la factura esté
 * pagada e incluya el libro digital lo valida LicenciaService.
 */
class OtorgarLicenciaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('compra')) && preg_match('/^(\d+)-(\d+)$/', $this->input('compra'), $m)) {
            $this->merge(['facturaId' => (int) $m[1], 'libroId' => (int) $m[2]]);
        }
    }

    public function rules(): array
    {
        return [
            'facturaId' => ['required', 'integer', Rule::exists('facturas', 'facturaId')->whereNull('fechaEliminacion')],
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')],
        ];
    }

    public function attributes(): array
    {
        return ['facturaId' => 'factura', 'libroId' => 'libro'];
    }

    public function messages(): array
    {
        return ['facturaId.required' => 'Seleccione la compra.', 'libroId.required' => 'Seleccione la compra.'];
    }
}
