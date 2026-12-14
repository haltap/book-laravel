<?php

namespace App\Catalogos;

use App\Models\Libro;
use App\Models\Categoria;
use App\Support\Busqueda;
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
        Busqueda::aplicar($consulta, $texto, ['nombre', 'codigo'], []);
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
            ['nombre' => 'codigo', 'etiqueta' => 'Código', 'tipo' => 'text', 'requerido' => true]
                + ($registro ? [] : ['generar' => route('categorias.codigo-nuevo'), 'generarCon' => 'nombre', 'ayuda' => 'Escríbalo o pulse «Generar»; si ya puso el nombre, usa sus primeras letras.']),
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

    /** Se retira aunque tenga libros: ellos conservan el nombre. */
    public function motivoNoEliminar(Model $registro): ?string
    {
        return null;
    }

    public function estadisticas(): array
    {
        return [
            ['Categorías', Categoria::count(), 'folder', Categoria::doesntHave('libros')->count().' sin libros'],
            ['Con libros', Categoria::has('libros')->count(), 'book-open', 'Visibles en la tienda'],
            ['Libros clasificados', Libro::count(), 'rectangle-stack', 'Sumando todas las categorías'],
            ['Retiradas', Categoria::onlyTrashed()->count(), 'archive-box', 'Sus libros conservan el nombre'],
        ];
    }

    public function avisoRetiro(): string
    {
        return 'Los libros que la usan la conservan, pero no se podrá elegir para otros.';
    }

    public function consejos(): array
    {
        return [
            'Use un nombre corto: aparece como botón en el catálogo.',
            'El código identifica la categoría y no se repite.',
            'La descripción ayuda a decidir dónde va cada libro.',
        ];
    }
}
