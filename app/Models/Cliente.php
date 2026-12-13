<?php

namespace App\Models;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cliente extends ModelBase
{
    protected $table = 'clientes';

    protected $primaryKey = 'clienteId';

    protected $fillable = [
        'codigo', 'nombreCompleto', 'rtnIdentidad', 'correo',
        'telefono', 'direccionEnvio', 'estadoRegistroId',
    ];

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoRegistro::class, 'estadoRegistroId', 'estadoRegistroId');
    }

    /** 1:1 — cuenta de acceso del cliente, si se registró. */
    public function usuario(): HasOne
    {
        return $this->hasOne(User::class, 'clienteId', 'clienteId');
    }

    /** Foto de perfil de su cuenta, para el personal; null si no tiene cuenta o no subió foto. */
    public function urlFoto(): ?string
    {
        $usuario = $this->usuario;

        return $usuario?->foto ? route('clientes.foto', ['cliente' => $this->clienteId, 'v' => $usuario->updated_at?->timestamp]) : null;
    }

    /** 1:N — un cliente tiene 0..N órdenes. */
    public function ordenes(): HasMany
    {
        return $this->hasMany(OrdenVenta::class, 'clienteId', 'clienteId');
    }

    /** 1:N — libros digitales que puede leer. */
    public function licencias(): HasMany
    {
        return $this->hasMany(LicenciaLectura::class, 'clienteId', 'clienteId');
    }

    /** 1:N — favoritos y solicitudes de espera. */
    public function seguimientos(): HasMany
    {
        return $this->hasMany(SeguimientoLibro::class, 'clienteId', 'clienteId');
    }
}
