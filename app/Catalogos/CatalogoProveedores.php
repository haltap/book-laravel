<?php

namespace App\Catalogos;

use App\Models\Proveedor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CatalogoProveedores extends Catalogo
{
    public function clave(): string
    {
        return 'proveedores';
    }

    public function titulo(): string
    {
        return 'Proveedores';
    }

    public function singular(): string
    {
        return 'proveedor';
    }

    public function nombre(Model $registro): string
    {
        return $registro->razonSocial;
    }

    public function consulta(): Builder
    {
        return Proveedor::with('estado');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        $consulta->where(fn (Builder $w) => $w->where('razonSocial', 'like', "%{$texto}%")
            ->orWhere('codigo', 'like', "%{$texto}%")->orWhere('rtn', 'like', "%{$texto}%"));
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre, código o RTN';
    }

    public function orden(): string
    {
        return 'razonSocial';
    }

    public function filtros(): array
    {
        return ['estado' => $this->filtroEstado()];
    }

    public function columnas(Model $registro): array
    {
        return [
            'Código' => $registro->codigo,
            'Razón social' => $registro->razonSocial,
            'RTN' => $registro->rtn,
            'Teléfono' => $registro->telefono,
            'Estado' => $registro->estado->nombre,
        ];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + ['Contacto' => $registro->nombreContacto, 'Correo' => $registro->correo];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'codigo', 'etiqueta' => 'Código', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'razonSocial', 'etiqueta' => 'Nombre o razón social', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'rtn', 'etiqueta' => 'RTN', 'tipo' => 'text', 'requerido' => true, 'ayuda' => '14 dígitos.'],
            ['nombre' => 'nombreContacto', 'etiqueta' => 'Contacto', 'tipo' => 'text'],
            ['nombre' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text'],
            ['nombre' => 'correo', 'etiqueta' => 'Correo electrónico', 'tipo' => 'email'],
            $this->campoEstado(),
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'codigo' => ['required', 'string', 'max:20', $this->unico('codigo', $registro)],
            'razonSocial' => ['required', 'string', 'max:150'],
            'rtn' => ['required', 'regex:/^[0-9]{14}$/', $this->unico('rtn', $registro)],
            'nombreContacto' => ['nullable', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:150'],
            'estadoRegistroId' => $this->reglaEstado(),
        ];
    }

    public function recurso(Model $registro): array
    {
        return [
            'proveedorId' => $registro->proveedorId,
            'codigo' => $registro->codigo,
            'razonSocial' => $registro->razonSocial,
            'rtn' => $registro->rtn,
            'nombreContacto' => $registro->nombreContacto,
            'telefono' => $registro->telefono,
            'correo' => $registro->correo,
            'estado' => ['codigo' => $registro->estado->codigo, 'nombre' => $registro->estado->nombre],
        ];
    }

    public function motivoNoEliminar(Model $registro): ?string
    {
        return $registro->reposiciones()->exists()
            ? 'No se puede eliminar: tiene entradas de inventario. Márquelo como inactivo.'
            : null;
    }
}
