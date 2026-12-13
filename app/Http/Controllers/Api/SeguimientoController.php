<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seguimiento\GuardarSeguimientoRequest;
use App\Http\Requests\Seguimiento\IndexSeguimientoRequest;
use App\Http\Resources\SeguimientoResource;
use App\Models\SeguimientoLibro;
use App\Queries\SeguimientoQuery;
use App\Services\SeguimientoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** API de favoritos y lista de deseados (Bearer de Sanctum). */
class SeguimientoController extends Controller
{
    public function __construct(private SeguimientoService $servicio) {}

    /** GET /api/seguimientos?q=&tipo=&estado=&fecha_desde=&fecha_hasta=&page=&per_page= */
    public function index(IndexSeguimientoRequest $request, SeguimientoQuery $consulta): AnonymousResourceCollection
    {
        return SeguimientoResource::collection($consulta->paginar($request->validated()));
    }

    public function show(int $seguimiento): SeguimientoResource
    {
        return new SeguimientoResource(SeguimientoLibro::with(['cliente', 'libro', 'tipo', 'estadoNotificacion'])->findOrFail($seguimiento));
    }

    public function store(GuardarSeguimientoRequest $request): JsonResponse
    {
        return (new SeguimientoResource($this->servicio->crear($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(GuardarSeguimientoRequest $request, int $seguimiento): SeguimientoResource
    {
        return new SeguimientoResource($this->servicio->actualizar($seguimiento, $request->validated()));
    }

    /** POST /api/seguimientos/{id}/avisar: envía el correo de disponibilidad. */
    public function avisar(int $seguimiento): SeguimientoResource
    {
        return new SeguimientoResource($this->servicio->avisar($seguimiento));
    }

    public function destroy(int $seguimiento): Response
    {
        $this->servicio->eliminar($seguimiento);

        return response()->noContent();
    }
}
