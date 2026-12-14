<?php

namespace App\Models;

use App\Models\Catalogos\EstadoLicencia;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenciaLectura extends ModelBase
{
    public const SIN_INICIAR = 'SIN_INICIAR';

    public const EN_PROGRESO = 'EN_PROGRESO';

    public const TERMINADO = 'TERMINADO';

    protected $table = 'licenciasLectura';

    protected $primaryKey = 'licenciaLecturaId';

    protected $fillable = [
        'codigoLicencia', 'clienteId', 'libroId', 'facturaId', 'fechaActivacion',
        'fechaUltimoAcceso', 'paginaActual', 'porcentajeAvance', 'estadoLicenciaId', 'fechaRevocacion',
    ];

    protected function casts(): array
    {
        return [
            'fechaActivacion' => 'datetime',
            'fechaUltimoAcceso' => 'datetime',
            'fechaRevocacion' => 'datetime',
            'paginaActual' => 'integer',
            'porcentajeAvance' => 'decimal:2',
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

    /** N:1 — factura pagada que originó la licencia. */
    public function factura(): BelongsTo
    {
        // Con las eliminadas: una licencia revocada sigue mostrando de qué factura salió.
        return $this->belongsTo(Factura::class, 'facturaId', 'facturaId')->withTrashed();
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoLicencia::class, 'estadoLicenciaId', 'estadoLicenciaId');
    }

    /** Etapa calculada a partir del porcentaje de avance (no se guarda). */
    protected function etapaLectura(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            (float) $this->porcentajeAvance <= 0 => self::SIN_INICIAR,
            (float) $this->porcentajeAvance >= 100 => self::TERMINADO,
            default => self::EN_PROGRESO,
        });
    }
}
