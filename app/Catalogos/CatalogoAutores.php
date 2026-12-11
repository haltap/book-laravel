<?php

namespace App\Catalogos;

use App\Models\Autor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CatalogoAutores extends Catalogo
{
    public function clave(): string
    {
        return 'autores';
    }

    public function titulo(): string
    {
        return 'Autores';
    }

    public function singular(): string
    {
        return 'autor';
    }

    public function nombre(Model $registro): string
    {
        return $registro->nombreCompleto;
    }

    public function consulta(): Builder
    {
        return Autor::withCount('libros');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        $consulta->where('nombreCompleto', 'like', "%{$texto}%");
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre del autor';
    }

    public function orden(): string
    {
        return 'nombreCompleto';
    }

    public function filtros(): array
    {
        $paises = Autor::whereNotNull('nacionalidad')->distinct()->orderBy('nacionalidad')->pluck('nacionalidad');

        return [
            'nacionalidad' => [
                'etiqueta' => 'Nacionalidad',
                'opciones' => $paises->combine($paises)->all(),
                'aplicar' => fn (Builder $q, string $pais) => $q->where('nacionalidad', $pais),
            ],
        ];
    }

    public function columnas(Model $registro): array
    {
        return ['Nombre' => $registro->nombreCompleto, 'Nacionalidad' => $registro->nacionalidad, 'Libros' => $registro->libros_count];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'nombreCompleto', 'etiqueta' => 'Nombre completo', 'tipo' => 'text', 'requerido' => true],
            ['nombre' => 'nacionalidad', 'etiqueta' => 'Nacionalidad', 'tipo' => 'text'],
        ];
    }

    public function reglas(?Model $registro): array
    {
        return [
            'nombreCompleto' => ['required', 'string', 'max:150', $this->unico('nombreCompleto', $registro)],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
        ];
    }

    public function recurso(Model $registro): array
    {
        return [
            'autorId' => $registro->autorId,
            'nombreCompleto' => $registro->nombreCompleto,
            'nacionalidad' => $registro->nacionalidad,
            'libros' => $registro->libros_count,
        ];
    }

    public function motivoNoEliminar(Model $registro): ?string
    {
        return $registro->libros()->exists() ? 'No se puede eliminar: tiene libros registrados.' : null;
    }
}
