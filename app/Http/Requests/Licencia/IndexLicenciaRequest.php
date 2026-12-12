<?php

namespace App\Http\Requests\Licencia;

use App\Http\Requests\ListadoRequest;
use App\Models\Catalogos\EstadoLicencia;
use App\Models\LicenciaLectura;
use App\Queries\LicenciaQuery;
use Illuminate\Validation\Rule;

class IndexLicenciaRequest extends ListadoRequest
{
    public const ETAPAS = [
        LicenciaLectura::SIN_INICIAR => 'Sin iniciar',
        LicenciaLectura::EN_PROGRESO => 'En progreso',
        LicenciaLectura::TERMINADO => 'Terminado',
    ];

    protected function filtros(): array
    {
        return [
            'estado' => ['nullable', Rule::exists(EstadoLicencia::class, 'codigo')],
            'etapa' => ['nullable', Rule::in(array_keys(self::ETAPAS))],
            'orden' => ['nullable', Rule::in(array_keys(LicenciaQuery::ORDENES))],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
