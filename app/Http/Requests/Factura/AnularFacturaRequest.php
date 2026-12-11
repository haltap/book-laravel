<?php

namespace App\Http\Requests\Factura;

use Illuminate\Foundation\Http\FormRequest;

class AnularFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['motivoAnulacion' => ['required', 'string', 'min:5', 'max:255']];
    }

    public function attributes(): array
    {
        return ['motivoAnulacion' => 'motivo de anulación'];
    }
}
