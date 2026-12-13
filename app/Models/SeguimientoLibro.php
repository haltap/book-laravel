<?php

namespace App\Models;

use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeguimientoLibro extends ModelBase
{
    protected $table = 'seguimientosLibro';

    protected $primaryKey = 'seguimientoLibroId';

    /** codigoSolicitud lo asigna el servicio. */
    protected $fillable = [
        'clienteId', 'libroId', 'tipoSeguimientoId', 'estadoNotificacionId',
        'fechaRegistro', 'fechaEnvioCorreo',
    ];

    protected function casts(): array
    {
        return [
            'fechaRegistro' => 'datetime',
            'fechaEnvioCorreo' => 'datetime',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'clienteId', 'clienteId')->withTrashed();
    }

    public function libro(): BelongsTo
    {
        return $this->belongsTo(Libro::class, 'libroId', 'libroId')->withTrashed();
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoSeguimiento::class, 'tipoSeguimientoId', 'tipoSeguimientoId');
    }

    public function estadoNotificacion(): BelongsTo
    {
        return $this->belongsTo(EstadoNotificacion::class, 'estadoNotificacionId', 'estadoNotificacionId');
    }
}
