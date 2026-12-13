<?php

namespace App\Catalogos;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Validation\ValidationException;

/**
 * Definición de un catálogo de datos maestros. Los controladores web y API son
 * comunes; cada subclase describe sus datos, reglas, filtros y cuándo se puede
 * eliminar un registro.
 */
abstract class Catalogo
{
    /** Segmento de la URL => definición. De aquí salen las rutas web y API. */
    public const TODOS = [
        'libros' => CatalogoLibros::class,
        'categorias' => CatalogoCategorias::class,
        'etiquetas' => CatalogoEtiquetas::class,
        'autores' => CatalogoAutores::class,
        'clientes' => CatalogoClientes::class,
        'proveedores' => CatalogoProveedores::class,
    ];

    public static function de(string $clave): self
    {
        $clase = self::TODOS[$clave] ?? abort(404);

        return app($clase);
    }

    abstract public function clave(): string;

    abstract public function titulo(): string;

    abstract public function singular(): string;

    /** Nombre que identifica a un registro en pantallas y mensajes. */
    abstract public function nombre(Model $registro): string;

    /** Consulta base con las relaciones que se muestran. */
    abstract public function consulta(): Builder;

    abstract public function buscar(Builder $consulta, string $texto): void;

    abstract public function ayudaBusqueda(): string;

    abstract public function orden(): string;

    /** Criterios de orden de la tabla: clave => [etiqueta, columna, dirección]. */
    public function ordenes(): array
    {
        $clave = $this->consulta()->getModel()->getKeyName();

        return [
            'az' => ['A–Z', $this->orden(), 'asc'],
            'za' => ['Z–A', $this->orden(), 'desc'],
            'recientes' => ['Más recientes', $clave, 'desc'],
            'antiguos' => ['Más antiguos', $clave, 'asc'],
        ];
    }

    /** @return array<string, array{etiqueta: string, opciones: array<int|string, string>, aplicar: callable}> */
    abstract public function filtros(): array;

    /** @return array<string, string|int|null> columna => valor visible en la tabla */
    abstract public function columnas(Model $registro): array;

    /** @return array<int, array<string, mixed>> campos del formulario */
    abstract public function campos(?Model $registro): array;

    /** @return array<string, array<int, mixed>> */
    abstract public function reglas(?Model $registro): array;

    /** @return array<string, mixed> representación JSON */
    abstract public function recurso(Model $registro): array;

    /** Motivo que impide eliminar, o null si se puede. */
    abstract public function motivoNoEliminar(Model $registro): ?string;

    /** Normaliza la entrada antes de validar. @return array<string, mixed> */
    public function preparar(array $entrada): array
    {
        return $entrada;
    }

    /** URL de la imagen de la ficha (portada, retrato…), o null. */
    public function imagen(Model $registro): ?string
    {
        return null;
    }

    /** Imagen de respaldo cuando el registro no tiene la suya (p. ej. un autor sin retrato), o null. */
    public function imagenRespaldo(Model $registro, bool $mini = false): ?string
    {
        return null;
    }

    /** Detalle de la ficha; por defecto, las mismas columnas de la tabla. */
    public function detalle(Model $registro): array
    {
        return $this->columnas($registro);
    }

    /** Valor actual de un campo en el formulario de edición. */
    public function valor(Model $registro, string $campo): mixed
    {
        return $registro->getAttribute($campo);
    }

    /** Cifras sobre el listado. @return array<int, array{0: string, 1: int|string, 2: string}> etiqueta, valor, icono */
    public function estadisticas(): array
    {
        return [];
    }

    /** Qué pasa al retirar un registro; se muestra en la confirmación. */
    /** Imagen pequeña para el avatar; si no hay, se muestran las iniciales. */
    public function avatar(Model $registro): ?string
    {
        return null;
    }

    public function avisoRetiro(): string
    {
        return 'Saldrá de las listas; el historial lo conserva.';
    }

    /** @return array<int, string> ayudas junto al formulario */
    public function consejos(): array
    {
        return [];
    }

    public function guardar(?Model $registro, array $datos): Model
    {
        return DB::transaction(function () use ($registro, $datos) {
            $registro ??= $this->consulta()->getModel()->newInstance();
            $registro->fill($datos)->save();

            return $registro;
        });
    }

    public function eliminar(Model $registro): void
    {
        DB::transaction(function () use ($registro) {
            $motivo = $this->motivoNoEliminar($registro);
            if ($motivo !== null) {
                throw ValidationException::withMessages(['estado' => $motivo]);
            }
            $registro->delete();
        });
    }

    protected function unico(string $columna, ?Model $registro): Unique
    {
        $modelo = $this->consulta()->getModel();

        return Rule::unique($modelo->getTable(), $columna)->ignore($registro?->getKey(), $modelo->getKeyName());
    }

    /** @return array<int, string> id => nombre */
    protected function estados(): array
    {
        return EstadoRegistro::activos()->pluck('nombre', 'estadoRegistroId')->all();
    }

    /** Filtro Activo/Inactivo de los catálogos con estado. */
    protected function filtroEstado(): array
    {
        return [
            'etiqueta' => 'Estado',
            'opciones' => EstadoRegistro::activos()->pluck('nombre', 'codigo')->all(),
            'aplicar' => fn (Builder $q, string $codigo) => $q->where('estadoRegistroId', EstadoRegistro::idDe($codigo)),
        ];
    }

    protected function campoEstado(): array
    {
        return ['nombre' => 'estadoRegistroId', 'etiqueta' => 'Estado', 'tipo' => 'select', 'requerido' => true, 'opciones' => $this->estados()];
    }

    protected function reglaEstado(): array
    {
        return ['required', 'integer', Rule::exists('estadosRegistro', 'estadoRegistroId')];
    }
}
