<?php

namespace App\Models;

use App\Models\Catalogos\EstadoRegistro;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Proveedor extends ModelBase
{
    protected $table = 'proveedores';

    protected $primaryKey = 'proveedorId';

    protected $fillable = [
        'codigo', 'razonSocial', 'rtn', 'nombreContacto',
        'telefono', 'correo', 'direccion', 'ciudad', 'notas', 'estadoRegistroId',
    ];

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoRegistro::class, 'estadoRegistroId', 'estadoRegistroId');
    }

    /** 1:N — un proveedor tiene 0..N entradas de inventario. */
    public function reposiciones(): HasMany
    {
        return $this->hasMany(ReposicionInventario::class, 'proveedorId', 'proveedorId');
    }
}
