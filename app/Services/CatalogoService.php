<?php

namespace App\Services;

use App\Catalogos\Catalogo;
use App\Http\Requests\ListadoRequest;
use App\Support\Busqueda;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/** Listado y guardado comunes a la web y la API de catálogos. */
class CatalogoService
{
    /** @return array{0: LengthAwarePaginator, 1: array<string, mixed>} página y criterios */
    public function listar(Catalogo $catalogo, Request $request): array
    {
        $filtros = $catalogo->filtros();
        $reglas = [
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', Rule::in(ListadoRequest::POR_PAGINA)],
        ];
        foreach ($filtros as $nombre => $filtro) {
            $reglas[$nombre] = ['nullable', Rule::in(array_keys($filtro['opciones']))];
        }
        $reglas['orden'] = ['nullable', Rule::in(array_keys($catalogo->ordenes()))];
        // Búsqueda normalizada y fechas/valores sobrantes fuera.
        $request->merge(['q' => Busqueda::normalizar($request->query('q'))]);
        $criterios = $request->validate($reglas);

        $consulta = $catalogo->consulta();
        if (($criterios['q'] ?? '') !== '') {
            $catalogo->buscar($consulta, $criterios['q']);
        }
        foreach ($filtros as $nombre => $filtro) {
            if (($criterios[$nombre] ?? '') !== '') {
                $filtro['aplicar']($consulta, (string) $criterios[$nombre]);
            }
        }
        [, $columna, $direccion] = $catalogo->ordenes()[$criterios['orden'] ?? 'az'] ?? $catalogo->ordenes()['az'];
        $pagina = $consulta->orderBy($columna, $direccion)->orderBy($consulta->getModel()->getKeyName())
            ->paginate((int) ($criterios['per_page'] ?? 15))
            ->appends(array_filter(array_diff_key($criterios, ['page' => null]), fn ($v) => $v !== null && $v !== ''));

        return [$pagina, $criterios];
    }

    public function guardar(Catalogo $catalogo, ?Model $registro, Request $request): Model
    {
        $entrada = $catalogo->preparar($request->all());
        $datos = Validator::make(
            $entrada,
            $catalogo->reglas($registro, $entrada), // algunos catálogos exigen según lo enviado
            [
                'numeroTomo.unique' => 'Esa saga ya tiene ese tomo en este formato.',
                'unique' => 'Ya existe un registro con ese valor en :attribute (puede ser uno eliminado).',
            ],
            collect($catalogo->campos($registro))->mapWithKeys(fn ($c) => [$c['nombre'] => mb_strtolower($c['etiqueta'])])->all(),
        )->validate();

        return $catalogo->guardar($registro, $datos);
    }
}
