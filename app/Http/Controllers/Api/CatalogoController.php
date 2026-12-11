<?php

namespace App\Http\Controllers\Api;

use App\Catalogos\Catalogo;
use App\Http\Controllers\Controller;
use App\Services\CatalogoService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;

/** API de catálogos (Bearer de Sanctum, solo personal). */
class CatalogoController extends Controller
{
    public function __construct(private CatalogoService $servicio) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $catalogo = $this->catalogo($request);
        [$pagina] = $this->servicio->listar($catalogo, $request);

        return JsonResource::collection($pagina->through(fn (Model $r) => $catalogo->recurso($r)));
    }

    public function show(Request $request): JsonResponse
    {
        $catalogo = $this->catalogo($request);

        return response()->json(['data' => $catalogo->recurso($this->registro($catalogo, $request))]);
    }

    public function store(Request $request): JsonResponse
    {
        $catalogo = $this->catalogo($request);
        $nuevo = $this->servicio->guardar($catalogo, null, $request);

        return response()->json(['data' => $catalogo->recurso($catalogo->consulta()->findOrFail($nuevo->getKey()))], Response::HTTP_CREATED);
    }

    public function update(Request $request): JsonResponse
    {
        $catalogo = $this->catalogo($request);
        $registro = $this->servicio->guardar($catalogo, $this->registro($catalogo, $request), $request);

        return response()->json(['data' => $catalogo->recurso($catalogo->consulta()->findOrFail($registro->getKey()))]);
    }

    public function destroy(Request $request): Response
    {
        $catalogo = $this->catalogo($request);
        $catalogo->eliminar($this->registro($catalogo, $request));

        return response()->noContent();
    }

    private function catalogo(Request $request): Catalogo
    {
        return Catalogo::de($request->route('catalogo'));
    }

    private function registro(Catalogo $catalogo, Request $request): Model
    {
        return $catalogo->consulta()->findOrFail($request->route('id'));
    }
}
