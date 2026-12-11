<?php

namespace App\Http\Requests\Reposicion;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Crear y editar una entrada de inventario. Que el libro tenga formato físico y
 * que la entrada siga en borrador lo valida ReposicionService.
 */
class GuardarReposicionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('reposicion');

        return [
            'proveedorId' => ['required', 'integer', Rule::exists('proveedores', 'proveedorId')
                ->whereNull('fechaEliminacion')
                ->where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))],
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'cantidadRecibida' => ['required', 'integer', 'min:1', 'max:10000'],
            'costoUnitario' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            // El mismo documento del proveedor no puede registrar dos veces el mismo libro.
            'numeroDocumentoProveedor' => ['required', 'string', 'max:40',
                Rule::unique('reposicionesInventario', 'numeroDocumentoProveedor')
                    ->where('proveedorId', $this->input('proveedorId'))
                    ->where('libroId', $this->input('libroId'))
                    ->ignore($id, 'reposicionInventarioId')],
            'fechaRecepcion' => ['required', 'date', 'before_or_equal:now'],
        ];
    }

    public function attributes(): array
    {
        return [
            'proveedorId' => 'proveedor',
            'libroId' => 'libro',
            'cantidadRecibida' => 'cantidad recibida',
            'costoUnitario' => 'costo unitario',
            'numeroDocumentoProveedor' => 'documento del proveedor',
            'fechaRecepcion' => 'fecha de recepción',
        ];
    }

    public function messages(): array
    {
        return [
            'numeroDocumentoProveedor.unique' => 'Ese documento del proveedor ya registró este libro.',
            'fechaRecepcion.before_or_equal' => 'La fecha de recepción no puede ser futura.',
        ];
    }
}
