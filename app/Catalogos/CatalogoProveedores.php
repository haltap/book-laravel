<?php

namespace App\Catalogos;

use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\EstadoRegistro;
use App\Models\Proveedor;
use App\Support\Busqueda;
use App\Support\Listas;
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
        Busqueda::aplicar($consulta, $texto, ['razonSocial', 'codigo', 'rtn'], []);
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
        return $this->columnas($registro) + [
            'Persona de contacto' => $registro->nombreContacto,
            'Correo' => $registro->correo,
            'Ciudad' => $registro->ciudad,
            'Dirección' => $registro->direccion,
            'Notas comerciales' => $registro->notas,
        ];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'codigo', 'etiqueta' => 'Código', 'tipo' => 'text', 'requerido' => true]
                + ($registro ? [] : ['generar' => route('proveedores.codigo-nuevo'), 'ayuda' => 'Escríbalo o pulse «Generar» para usar el siguiente libre.']),
            ['nombre' => 'razonSocial', 'etiqueta' => 'Nombre o razón social', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'rtn', 'etiqueta' => 'RTN', 'tipo' => 'text', 'requerido' => true, 'ayuda' => '14 dígitos.'],
            ['nombre' => 'nombreContacto', 'etiqueta' => 'Persona de contacto', 'tipo' => 'text', 'max' => 150],
            ['nombre' => 'telefono', 'etiqueta' => 'Teléfono', 'tipo' => 'text', 'max' => 20, 'ayuda' => 'Solo números, espacios, + - ( ).'],
            ['nombre' => 'correo', 'etiqueta' => 'Correo electrónico', 'tipo' => 'email', 'max' => 150],
            ['nombre' => 'ciudad', 'etiqueta' => 'Ciudad', 'tipo' => 'select', 'opciones' => Listas::opciones(Listas::CIUDADES_HONDURAS, Proveedor::whereNotNull('ciudad')->distinct()->pluck('ciudad')->push($registro?->ciudad)), 'ayuda' => 'Opcional. Escriba en la barra para buscar en la lista.'],
            ['nombre' => 'direccion', 'etiqueta' => 'Dirección', 'tipo' => 'text', 'max' => 255, 'ancho' => true],
            ['nombre' => 'notas', 'etiqueta' => 'Notas comerciales', 'tipo' => 'textarea', 'max' => 1000, 'ayuda' => 'Condiciones de pago, tiempos de entrega, descuentos… Máximo 1000 caracteres.'],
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
            'telefono' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+()\s-]{8,20}$/'],
            'correo' => ['nullable', 'email', 'max:150'],
            'ciudad' => ['nullable', 'string', 'max:80'],
            'direccion' => ['nullable', 'string', 'max:255'],
            'notas' => ['nullable', 'string', 'max:1000'],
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
            'ciudad' => $registro->ciudad,
            'direccion' => $registro->direccion,
            'notas' => $registro->notas,
            'estado' => ['codigo' => $registro->estado->codigo, 'nombre' => $registro->estado->nombre],
        ];
    }

    /** El historial no lo impide; solo una entrada a medias. */
    public function motivoNoEliminar(Model $registro): ?string
    {
        $borrador = $registro->reposiciones()->whereHas('estado', fn ($q) => $q->where('codigo', EstadoReposicion::BORRADOR))->exists();

        return $borrador ? 'No se puede retirar todavía: tiene entradas en borrador. Confírmelas o anúlelas primero.' : null;
    }

    public function estadisticas(): array
    {
        return [
            ['Proveedores', Proveedor::count(), 'building-storefront', 'Registrados'],
            ['Activos', Proveedor::whereHas('estado', fn ($q) => $q->where('codigo', EstadoRegistro::ACTIVO))->count(), 'check-circle', 'Disponibles para entradas'],
            ['Con entradas', Proveedor::has('reposiciones')->count(), 'truck', 'Han abastecido el inventario'],
            ['Retirados', Proveedor::onlyTrashed()->count(), 'archive-box', 'Sus entradas se conservan'],
        ];
    }

    public function avisoRetiro(): string
    {
        return 'Sus entradas de inventario lo conservan, pero no se podrá usar en otras.';
    }

    public function consejos(): array
    {
        return [
            'El RTN tiene 14 dígitos y no se repite.',
            'Anote la persona de contacto para hacer pedidos.',
            'Las notas comerciales sirven para plazos y condiciones.',
        ];
    }
}
