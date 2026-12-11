<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Emitir factura desde una orden. Estado de la orden y factura vigente los valida FacturaService. */
class EmitirFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ordenVentaId' => ['required', 'integer', Rule::exists('ordenesVenta', 'ordenVentaId')->whereNull('fechaEliminacion')],
            'metodoPagoId' => ['required', 'integer', Rule::exists('metodosPago', 'metodoPagoId')->where('activo', true)],
            'descuento' => ['nullable', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
        ];
    }

    public function attributes(): array
    {
        return ['ordenVentaId' => 'orden de venta', 'metodoPagoId' => 'método de pago', 'descuento' => 'descuento'];
    }
}
