<?php

namespace App\Support;

use Illuminate\Support\Str;

/** Listas de apoyo para los campos con muchas opciones (se combinan con lo que ya hay guardado). */
class Listas
{
    public const PAISES = [
        'Alemania', 'Argentina', 'Australia', 'Bolivia', 'Brasil', 'Canadá', 'Chile', 'China', 'Colombia', 'Corea del Sur', 'Costa Rica',
        'Cuba', 'Dinamarca', 'Ecuador', 'El Salvador', 'España', 'Estados Unidos', 'Francia', 'Guatemala', 'Haití', 'Honduras', 'Inglaterra',
        'India', 'Irlanda', 'Italia', 'Jamaica', 'Japón', 'México', 'Nicaragua', 'Noruega', 'Países Bajos', 'Panamá', 'Paraguay', 'Perú',
        'Polonia', 'Portugal', 'Puerto Rico', 'Reino Unido', 'República Dominicana', 'Rusia', 'Suecia', 'Suiza', 'Uruguay', 'Venezuela',
    ];

    public const CIUDADES_HONDURAS = [
        'Choluteca', 'Comayagua', 'Danlí', 'El Progreso', 'Juticalpa', 'La Ceiba', 'La Esperanza', 'Nacaome', 'Puerto Cortés', 'Roatán',
        'San Lorenzo', 'San Pedro Sula', 'Santa Bárbara', 'Santa Rosa de Copán', 'Siguatepeque', 'Tegucigalpa', 'Tela', 'Tocoa', 'Trujillo',
        'Choloma', 'Villanueva', 'Yoro',
    ];

    /**
     * Opciones valor => texto: la lista base más los valores ya guardados (p. ej. «Japonesa»), sin repetir y en orden alfabético.
     *
     * @param  array<int, string>  $base
     * @param  iterable<int, string|null>  $existentes
     * @return array<string, string>
     */
    public static function opciones(array $base, iterable $existentes = []): array
    {
        return collect($base)->merge($existentes)->filter()->unique()
            ->sortBy(fn (string $v) => Str::lower(Str::ascii($v)))->values()
            ->mapWithKeys(fn (string $v) => [$v => $v])->all();
    }
}
