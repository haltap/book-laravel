<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrdenVenta\CambiarEstadoOrdenRequest;
use App\Http\Requests\OrdenVenta\GuardarOrdenVentaRequest;
use App\Http\Requests\OrdenVenta\IndexOrdenVentaRequest;
use App\Http\Resources\OrdenVentaResource;
use App\Models\OrdenVenta;
use App\Queries\OrdenVentaQuery;
use App\Services\OrdenVentaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** API de órdenes de venta (Bearer de Sanctum). La lógica vive en el servicio. */
class OrdenVentaController extends Controller
{
    public function __construct(private OrdenVentaService $servicio) {}

    /** GET /api/ordenes?q=&estado=&modalidad=&fecha_desde=&fecha_hasta=&page=&per_page= */
    public function index(IndexOrdenVentaRequest $request, OrdenVentaQuery $consulta): AnonymousResourceCollection
    {
        return OrdenVentaResource::collection($consulta->paginar($request->validated()));
    }

    public function show(int $orden): OrdenVentaResource
    {
        return new OrdenVentaResource(
            OrdenVenta::with(['cliente', 'estado', 'detalles.libro', 'detalles.modalidad'])->findOrFail($orden)
        );
    }

    public function store(GuardarOrdenVentaRequest $request): JsonResponse
    {
        return (new OrdenVentaResource($this->servicio->crearDesdeAdministracion($request->validated())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(GuardarOrdenVentaRequest $request, int $orden): OrdenVentaResource
    {
        return new OrdenVentaResource($this->servicio->actualizar($orden, $request->validated()));
    }

    /** PATCH /api/ordenes/{orden}/estado  {"estado": "CONFIRMADA"} */
    public function cambiarEstado(CambiarEstadoOrdenRequest $request, int $orden): OrdenVentaResource
    {
        return new OrdenVentaResource($this->servicio->cambiarEstado($orden, $request->validated('estado')));
    }

    public function destroy(int $orden): Response
    {
        $this->servicio->eliminar($orden);

        return response()->noContent();
    }
}
