<?php

namespace App\Http\Requests\OrdenVenta;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación de crear y editar una orden (web y API).
 * Las reglas de negocio (modalidad según formato, digital con cantidad 1,
 * líneas repetidas, estado editable) las aplica OrdenVentaService.
 */
class GuardarOrdenVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * El formulario web envía filas vacías para agregar libros; se descartan
     * antes de validar.
     */
    protected function prepareForValidation(): void
    {
        if (is_array($this->input('detalles'))) {
            $this->merge([
                'detalles' => array_values(array_filter(
                    $this->input('detalles'),
                    fn ($linea) => is_array($linea) && filled($linea['libroId'] ?? null)
                )),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            // Solo clientes activos y no eliminados.
            'clienteId' => ['required', 'integer', Rule::exists('clientes', 'clienteId')
                ->whereNull('fechaEliminacion')
                ->where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))],
            'direccionEnvio' => ['nullable', 'string', 'max:255'],
            'detalles' => ['required', 'array', 'min:1', 'max:50'],
            'detalles.*.libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'detalles.*.modalidadLibroId' => ['required', 'integer', Rule::exists('modalidadesLibro', 'modalidadLibroId')],
            'detalles.*.cantidad' => ['required', 'integer', 'min:1', 'max:999'],
            'detalles.*.precioUnitario' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
        ];
    }

    public function attributes(): array
    {
        return [
            'clienteId' => 'cliente',
            'direccionEnvio' => 'dirección de envío',
            'detalles' => 'libros de la orden',
            'detalles.*.libroId' => 'libro',
            'detalles.*.modalidadLibroId' => 'modalidad',
            'detalles.*.cantidad' => 'cantidad',
            'detalles.*.precioUnitario' => 'precio unitario',
        ];
    }

    public function messages(): array
    {
        return [
            'detalles.required' => 'Agregue al menos un libro a la orden.',
            'detalles.min' => 'Agregue al menos un libro a la orden.',
        ];
    }
}
