<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reposicion\GuardarReposicionRequest;
use App\Http\Requests\Reposicion\IndexReposicionRequest;
use App\Http\Resources\ReposicionResource;
use App\Models\ReposicionInventario;
use App\Queries\ReposicionQuery;
use App\Services\ReposicionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** API de reposición de inventario (Bearer de Sanctum). */
class ReposicionController extends Controller
{
    public function __construct(private ReposicionService $servicio) {}

    /** GET /api/reposiciones?q=&estado=&proveedor=&fecha_desde=&fecha_hasta=&page=&per_page= */
    public function index(IndexReposicionRequest $request, ReposicionQuery $consulta): AnonymousResourceCollection
    {
        return ReposicionResource::collection($consulta->paginar($request->validated()));
    }

    public function show(int $reposicion): ReposicionResource
    {
        return new ReposicionResource(ReposicionInventario::with(['proveedor', 'libro', 'estado'])->findOrFail($reposicion));
    }

    public function store(GuardarReposicionRequest $request): JsonResponse
    {
        return (new ReposicionResource($this->servicio->crear($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(GuardarReposicionRequest $request, int $reposicion): ReposicionResource
    {
        return new ReposicionResource($this->servicio->actualizar($reposicion, $request->validated()));
    }

    /** POST /api/reposiciones/{id}/confirmar: suma existencias y avisa a la lista de deseados. */
    public function confirmar(int $reposicion): ReposicionResource
    {
        [$entrada, $avisados] = $this->servicio->confirmar($reposicion);
        $entrada->clientesAvisados = $avisados;

        return new ReposicionResource($entrada);
    }

    public function anular(int $reposicion): ReposicionResource
    {
        return new ReposicionResource($this->servicio->anular($reposicion));
    }

    public function destroy(int $reposicion): Response
    {
        $this->servicio->eliminar($reposicion);

        return response()->noContent();
    }
}
