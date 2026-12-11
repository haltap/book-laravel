<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Licencia\AvanceLicenciaRequest;
use App\Http\Requests\Licencia\IndexLicenciaRequest;
use App\Http\Requests\Licencia\OtorgarLicenciaRequest;
use App\Http\Resources\LicenciaResource;
use App\Models\LicenciaLectura;
use App\Queries\LicenciaQuery;
use App\Services\LicenciaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/** API de licencias de lectura (Bearer de Sanctum). */
class LicenciaController extends Controller
{
    public function __construct(private LicenciaService $servicio) {}

    /** GET /api/licencias?q=&estado=&etapa=&fecha_desde=&fecha_hasta=&page=&per_page= */
    public function index(IndexLicenciaRequest $request, LicenciaQuery $consulta): AnonymousResourceCollection
    {
        return LicenciaResource::collection($consulta->paginar($request->validated()));
    }

    public function show(int $licencia): LicenciaResource
    {
        return new LicenciaResource(LicenciaLectura::with(['cliente', 'libro', 'factura', 'estado'])->findOrFail($licencia));
    }

    public function store(OtorgarLicenciaRequest $request): JsonResponse
    {
        return (new LicenciaResource($this->servicio->otorgar($request->validated())))
            ->response()->setStatusCode(Response::HTTP_CREATED);
    }

    /** PUT /api/licencias/{id}: registra el avance de lectura. */
    public function update(AvanceLicenciaRequest $request, int $licencia): LicenciaResource
    {
        return new LicenciaResource($this->servicio->actualizarAvance($licencia, $request->validated()));
    }

    public function revocar(int $licencia): LicenciaResource
    {
        return new LicenciaResource($this->servicio->revocar($licencia));
    }

    public function reactivar(int $licencia): LicenciaResource
    {
        return new LicenciaResource($this->servicio->reactivar($licencia));
    }

    /** POST /api/licencias/{id}/acceso: valida que puede leer (403 si no) y registra el acceso. */
    public function acceso(int $licencia): LicenciaResource
    {
        return new LicenciaResource($this->servicio->registrarAcceso($licencia));
    }

    public function destroy(int $licencia): Response
    {
        $this->servicio->eliminar($licencia);

        return response()->noContent();
    }
}
