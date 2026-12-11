<?php

namespace App\Models\Catalogos;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Base de los catálogos de valores (estados, tipos, formatos, métodos de pago...).
 * Son datos de referencia cargados por CatalogosSeeder: no llevan auditoría ni
 * borrado suave. El código de negocio los identifica por "codigo", nunca por id.
 */
abstract class ModeloCatalogo extends Model
{
    public const CREATED_AT = 'fechaCreacion';

    public const UPDATED_AT = 'fechaActualizacion';

    protected $fillable = ['codigo', 'nombre', 'descripcion', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    /** Id del registro con ese código; falla si el catálogo no fue sembrado. */
    public static function idDe(string $codigo): int
    {
        $id = static::query()->where('codigo', $codigo)->value((new static)->getKeyName());
        if ($id === null) {
            throw new \RuntimeException(static::class." no tiene el código {$codigo}. Ejecute los seeders.");
        }

        return (int) $id;
    }

    /** Solo registros activos, ordenados por id (para selectores de formularios). */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true)->orderBy($this->getKeyName());
    }
}
