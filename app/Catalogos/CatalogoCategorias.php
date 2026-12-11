<?php

namespace App\Catalogos;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CatalogoCategorias extends Catalogo
{
    public function clave(): string
    {
        return 'categorias';
    }

    public function titulo(): string
    {
        return 'Categorías';
    }

    public function singular(): string
    {
        return 'categoría';
    }

    public function nombre(Model $registro): string
    {
        return $registro->nombre;
    }

    public function consulta(): Builder
    {
        return Categoria::with('estado')->withCount('libros');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        $consulta->where(fn (Builder $w) => $w->where('nombre', 'like', "%{$texto}%")->orWhere('codigo', 'like', "%{$texto}%"));
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre o código';
    }

    public function orden(): string
    {
        return 'nombre';
    }

    public function filtros(): array
    {
        return ['estado' => $this->filtroEstado()];
    }

    public function columnas(Model $registro): array
    {
        return [
            'Código' => $registro->codigo,
            'Nombre' => $registro->nombre,
            'Sección' => $registro->seccionTienda,
            'Libros' => $registro->libros_count,
            'Estado' => $registro->estado->nombre,
        ];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + ['Descripción' => $registro->descripcion];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'codigo', 'etiqueta' => 'Código', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'nombre', 'etiqueta' => 'Nombre', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'seccionTienda', 'etiqueta' => 'Sección o pasillo', 'tipo' => 'text'],
            $this->campoEstado(),
            ['nombre' => 'descripcion', 'etiqueta' => 'Descripción', 'tipo' => 'textarea'],
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'codigo' => ['required', 'string', 'max:20', $this->unico('codigo', $registro)],
            'nombre' => ['required', 'string', 'max:100', $this->unico('nombre', $registro)],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'seccionTienda' => ['nullable', 'string', 'max:60'],
            'estadoRegistroId' => $this->reglaEstado(),
        ];
    }

    public function recurso(Model $registro): array
    {
        return [
            'categoriaId' => $registro->categoriaId,
            'codigo' => $registro->codigo,
            'nombre' => $registro->nombre,
            'descripcion' => $registro->descripcion,
            'seccionTienda' => $registro->seccionTienda,
            'estado' => ['codigo' => $registro->estado->codigo, 'nombre' => $registro->estado->nombre],
            'libros' => $registro->libros_count,
        ];
    }

    public function motivoNoEliminar(Model $registro): ?string
    {
        return $registro->libros()->exists()
            ? 'No se puede eliminar: tiene libros. Márquela como inactiva.'
            : null;
    }
}
