<?php

namespace App\Catalogos;

use App\Models\Etiqueta;
use App\Support\Busqueda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CatalogoEtiquetas extends Catalogo
{
    public function clave(): string
    {
        return 'etiquetas';
    }

    public function titulo(): string
    {
        return 'Etiquetas';
    }

    public function singular(): string
    {
        return 'etiqueta';
    }

    public function nombre(Model $registro): string
    {
        return $registro->nombre;
    }

    public function consulta(): Builder
    {
        return Etiqueta::withCount('libros');
    }

    public function buscar(Builder $consulta, string $texto): void
    {
        Busqueda::aplicar($consulta, $texto, ['nombre', 'descripcion'], []);
    }

    public function ayudaBusqueda(): string
    {
        return 'Nombre o descripción';
    }

    public function orden(): string
    {
        return 'nombre';
    }

    public function ordenes(): array
    {
        return parent::ordenes() + [
            'mas' => ['Más libros', 'libros_count', 'desc'],
            'menos' => ['Menos libros', 'libros_count', 'asc'],
        ];
    }

    public function filtros(): array
    {
        return [
            'uso' => [
                'etiqueta' => 'Uso',
                'opciones' => ['CON_LIBROS' => 'Con libros', 'SIN_LIBROS' => 'Sin libros (se pueden eliminar)'],
                'aplicar' => fn (Builder $q, string $uso) => $uso === 'CON_LIBROS' ? $q->whereHas('libros') : $q->whereDoesntHave('libros'),
            ],
        ];
    }

    public function columnas(Model $registro): array
    {
        return [
            'Etiqueta' => $registro->nombre,
            'Descripción' => $registro->descripcion,
            'Libros' => $registro->libros_count,
        ];
    }

    public function detalle(Model $registro): array
    {
        return $this->columnas($registro) + ['Creada' => $registro->fechaCreacion?->format('d/m/Y')];
    }

    public function campos(?Model $registro): array
    {
        return [
            ['nombre' => 'nombre', 'etiqueta' => 'Nombre', 'tipo' => 'text', 'requerido' => true, 'max' => 40, 'ayuda' => 'Corto y claro: Drama, Suspenso, Serie completa.'],
            ['nombre' => 'descripcion', 'etiqueta' => 'Descripción', 'tipo' => 'text', 'max' => 200, 'ayuda' => 'Opcional.'],
        ];
    }

    public function preparar(array $entrada): array
    {
        if (is_string($entrada['nombre'] ?? null)) {
            $entrada['nombre'] = Busqueda::normalizar($entrada['nombre']);
        }

        return $entrada;
    }

    public function reglas(?Model $registro): array
    {
        return [
            'nombre' => ['required', 'string', 'max:40', $this->unico('nombre', $registro),
                // Sin distinguir mayúsculas, y también contra las eliminadas (la restricción única las cuenta).
                fn ($atributo, $valor, $fallar) => Etiqueta::withTrashed()->whereRaw('lower(nombre) = ?', [mb_strtolower((string) $valor)])
                    ->when($registro, fn ($q) => $q->whereKeyNot($registro->getKey()))->exists()
                    ? $fallar('Ya existe una etiqueta con ese nombre (puede ser una eliminada).') : null, ],
            'descripcion' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function recurso(Model $registro): array
    {
        return [
            'etiquetaId' => $registro->etiquetaId,
            'nombre' => $registro->nombre,
            'descripcion' => $registro->descripcion,
            'libros' => $registro->libros_count ?? $registro->libros()->count(),
        ];
    }

    public function relacionados(Model $registro): ?array
    {
        return [
            'titulo' => 'Libros con esta etiqueta',
            'vacio' => 'Ningún libro tiene esta etiqueta: se puede eliminar.',
            'items' => $registro->libros()->orderBy('titulo')->get()->map(fn ($l) => [
                'texto' => $l->titulo,
                'url' => route('libros.show', $l->libroId),
            ])->all(),
        ];
    }

    /** Regla de integridad: una etiqueta en uso no se elimina; primero se quita de los libros. */
    public function motivoNoEliminar(Model $registro): ?string
    {
        $n = $registro->libros()->count();

        return $n === 0 ? null : sprintf(
            'No se puede eliminar «%s»: está asignada a %d %s. Primero quite la etiqueta de %s.',
            $registro->nombre, $n, $n === 1 ? 'libro' : 'libros', $n === 1 ? 'ese libro' : 'esos libros',
        );
    }
}
