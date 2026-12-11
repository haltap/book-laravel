<?php

namespace App\Http\Requests\OrdenVenta;

use App\Models\Catalogos\EstadoOrden;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Estados que se pueden pedir directamente. FACTURADA no está: la asigna el
 * módulo de facturación al emitir la factura.
 */
class CambiarEstadoOrdenRequest extends FormRequest
{
    public const PERMITIDOS = [
        EstadoOrden::CONFIRMADA, EstadoOrden::CANCELADA, EstadoOrden::ENVIADA, EstadoOrden::ENTREGADA,
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['estado' => ['required', 'string', Rule::in(self::PERMITIDOS)]];
    }
}
