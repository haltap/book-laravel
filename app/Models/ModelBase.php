<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

/**
 * Modelo base de las entidades de negocio (ISC-305), con nombres en camelCase.
 *
 * - Borrado suave (SoftDeletes): delete() llena fechaEliminacion en lugar de borrar la fila.
 * - Auditoría automática: creadoPor, actualizadoPor y eliminadoPor guardan el id del
 *   usuario autenticado (sesión web o token Sanctum). Guardan el creador y los
 *   últimos responsables; no son un historial de todos los cambios.
 *
 * Cada tabla hija necesita en su migración:
 *   $table->integer('creadoPor');
 *   $table->integer('eliminadoPor')->nullable();
 *   $table->integer('actualizadoPor')->nullable();
 *   $table->dateTime('fechaCreacion')->nullable();
 *   $table->dateTime('fechaActualizacion')->nullable();
 *   $table->softDeletes('fechaEliminacion');
 * Los campos de auditoría nunca van en $fillable.
 */
abstract class ModelBase extends Model
{
    use SoftDeletes;

    public const CREATED_AT = 'fechaCreacion';

    public const UPDATED_AT = 'fechaActualizacion';

    public const DELETED_AT = 'fechaEliminacion';

    /** Id del usuario autenticado; sin usuario no se permite escribir. */
    protected static function actorId(): int
    {
        $id = Auth::id();
        if ($id === null) {
            throw new \LogicException('Se requiere un actor autenticado para auditar.');
        }

        return (int) $id;
    }

    protected static function booted(): void
    {
        static::creating(function ($model) {
            $model->creadoPor = static::actorId();
            $model->actualizadoPor = null;
            $model->eliminadoPor = null;
            $model->{static::DELETED_AT} = null;
        });

        static::updating(function ($model) {
            $model->actualizadoPor = static::actorId();
        });

        static::deleting(function ($model) {
            if ($model->isForceDeleting()) {
                throw new \LogicException('Solo se permite borrado suave.');
            }
            $model->eliminadoPor = static::actorId();
            // saveQuietly evita que el borrado se registre también como edición.
            $model->saveQuietly();
        });

        static::restoring(function ($model) {
            static::actorId();
            $model->eliminadoPor = null;
        });
    }
}
