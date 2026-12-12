<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Factura\ActualizarFacturaRequest;
use App\Http\Requests\Factura\AnularFacturaRequest;
use App\Http\Requests\Factura\EmitirFacturaRequest;
use App\Http\Requests\Factura\IndexFacturaRequest;
use App\Http\Requests\Factura\PagarFacturaRequest;
use App\Http\Resources\FacturaResource;
use App\Models\Factura;
use App\Queries\FacturaQuery;
use App\Services\FacturaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** API de facturación (Bearer de Sanctum). */
class FacturaController extends Controller
{
    public function __construct(private FacturaService $servicio) {}

    /** GET /api/facturas?q=&estado=&metodo_pago=&fecha_desde=&fecha_hasta=&page=&per_page= */
    public function index(IndexFacturaRequest $request, FacturaQuery $consulta): AnonymousResourceCollection
    {
        return FacturaResource::collection($consulta->paginar($request->validated()));
    }

    public function show(int $factura): FacturaResource
    {
        return new FacturaResource(
            Factura::with(['orden', 'estado', 'metodoPago', 'detalles.modalidad', 'licencias.estado'])->findOrFail($factura)
        );
    }

    public function store(EmitirFacturaRequest $request): JsonResponse
    {
        return (new FacturaResource($this->servicio->emitir($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(ActualizarFacturaRequest $request, int $factura): FacturaResource
    {
        return new FacturaResource($this->servicio->actualizar($factura, $request->validated()));
    }

    /** POST /api/facturas/{factura}/pagar */
    public function pagar(PagarFacturaRequest $request, int $factura): FacturaResource
    {
        return new FacturaResource($this->servicio->pagar($factura, $request->validated('montoRecibido')));
    }

    /** POST /api/facturas/{factura}/anular  {"motivoAnulacion": "..."} */
    public function anular(AnularFacturaRequest $request, int $factura): FacturaResource
    {
        return new FacturaResource($this->servicio->anular($factura, $request->validated('motivoAnulacion')));
    }

    public function destroy(int $factura): Response
    {
        $this->servicio->eliminar($factura);

        return response()->noContent();
    }
}
