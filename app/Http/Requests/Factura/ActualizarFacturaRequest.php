<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Corrección de datos no monetarios de una factura emitida. */
class ActualizarFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metodoPagoId' => ['required', 'integer', Rule::exists('metodosPago', 'metodoPagoId')->where('activo', true)],
            // DNI (13 dígitos) o RTN (14 dígitos), opcional: consumidor final.
            'rtnIdentidadCliente' => ['nullable', 'string', 'regex:/^[0-9]{13,14}$/'],
        ];
    }

    public function attributes(): array
    {
        return ['metodoPagoId' => 'método de pago', 'rtnIdentidadCliente' => 'RTN o identidad'];
    }

    public function messages(): array
    {
        return ['rtnIdentidadCliente.regex' => 'El RTN o identidad debe tener 13 o 14 dígitos, sin guiones.'];
    }
}
