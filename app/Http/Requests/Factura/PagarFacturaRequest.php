<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;

/** Registrar el pago. El monto recibido solo se exige (y valida contra el total) si la factura es en efectivo: lo hace FacturaService. */
class PagarFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $monto = str_replace([',', ' ', 'L'], '', (string) $this->input('montoRecibido'));
        $this->merge(['montoRecibido' => $monto === '' ? null : $monto]);
    }

    public function rules(): array
    {
        return ['montoRecibido' => ['nullable', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2']];
    }

    public function messages(): array
    {
        return [
            'montoRecibido.numeric' => 'Escriba el efectivo recibido solo con números, por ejemplo 250.00.',
            'montoRecibido.decimal' => 'El efectivo recibido admite hasta 2 decimales.',
            'montoRecibido.min' => 'El efectivo recibido no puede ser negativo.',
        ];
    }
}
