<?php

namespace App\Http\Requests\Seguimiento;

use App\Models\Catalogos\EstadoRegistro;
use App\Models\Catalogos\TipoSeguimiento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Crear (cliente, libro y tipo) o editar (solo el tipo) un seguimiento. Que la
 * lista de deseados sea de un libro físico agotado lo valida SeguimientoService.
 */
class GuardarSeguimientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tipo = ['required', Rule::in([TipoSeguimiento::FAVORITO, TipoSeguimiento::EN_ESPERA])];
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            return ['tipo' => $tipo];
        }

        return [
            'clienteId' => ['required', 'integer', Rule::exists('clientes', 'clienteId')
                ->whereNull('fechaEliminacion')
                ->where('estadoRegistroId', EstadoRegistro::idDe(EstadoRegistro::ACTIVO))],
            'libroId' => ['required', 'integer', Rule::exists('libros', 'libroId')->whereNull('fechaEliminacion')],
            'tipo' => $tipo,
        ];
    }

    public function attributes(): array
    {
        return ['clienteId' => 'cliente', 'libroId' => 'libro', 'tipo' => 'tipo de solicitud'];
    }
}
