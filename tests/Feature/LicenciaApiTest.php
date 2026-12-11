<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoLicencia;
use App\Models\Factura;
use App\Models\LicenciaLectura;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class LicenciaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed();
        Sanctum::actingAs(User::firstOrFail());
    }

    private function activa(): LicenciaLectura
    {
        return LicenciaLectura::where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->orderBy('licenciaLecturaId')->firstOrFail();
    }

    private function eliminada(): LicenciaLectura
    {
        return LicenciaLectura::onlyTrashed()->firstOrFail();
    }

    public function test_requiere_token(): void
    {
        $this->app['auth']->forgetGuards();
        $this->withHeaders(['Authorization' => ''])->getJson('/api/licencias')->assertUnauthorized();
    }

    public function test_lista_con_busqueda_filtros_y_paginacion(): void
    {
        $total = LicenciaLectura::count();
        $this->assertGreaterThan(10, $total);
        $this->getJson('/api/licencias?per_page=10&page=2')->assertOk()
            ->assertJsonPath('meta.total', $total)->assertJsonPath('meta.current_page', 2);

        $this->getJson('/api/licencias?estado=REVOCADA')->assertOk()->assertJsonPath('meta.total', 1);

        $terminadas = LicenciaLectura::where('porcentajeAvance', '>=', 100)->count();
        $respuesta = $this->getJson('/api/licencias?etapa=TERMINADO&per_page=50')->assertOk()->assertJsonPath('meta.total', $terminadas);
        $this->assertSame(['TERMINADO'], collect($respuesta->json('data'))->pluck('etapaLectura')->unique()->values()->all());

        $licencia = $this->activa();
        $this->getJson('/api/licencias?q='.$licencia->codigoLicencia)->assertOk()
            ->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.codigoLicencia', $licencia->codigoLicencia);

        $this->getJson('/api/licencias?etapa=CASI&estado=PERDIDA')->assertUnprocessable()->assertJsonValidationErrors(['etapa', 'estado']);
    }

    public function test_otorgar_desde_compra_pagada_reactiva_la_eliminada(): void
    {
        $eliminada = $this->eliminada();

        $this->postJson('/api/licencias', ['facturaId' => $eliminada->facturaId, 'libroId' => $eliminada->libroId])
            ->assertCreated()
            ->assertJsonPath('data.codigoLicencia', $eliminada->codigoLicencia)
            ->assertJsonPath('data.estado.codigo', EstadoLicencia::ACTIVA);

        // Ya activa: no se otorga dos veces.
        $this->postJson('/api/licencias', ['facturaId' => $eliminada->facturaId, 'libroId' => $eliminada->libroId])
            ->assertUnprocessable()->assertJsonValidationErrors(['libroId']);
    }

    public function test_otorgar_valida_factura_y_libro(): void
    {
        $this->postJson('/api/licencias', [])->assertUnprocessable()->assertJsonValidationErrors(['facturaId', 'libroId']);

        $emitida = Factura::whereHas('estado', fn ($q) => $q->where('codigo', 'EMITIDA'))->firstOrFail();
        $this->postJson('/api/licencias', ['facturaId' => $emitida->facturaId, 'libroId' => 1])
            ->assertUnprocessable()->assertJsonValidationErrors(['facturaId']);

        $eliminada = $this->eliminada();
        $otroLibro = $eliminada->libroId === 1 ? 2 : 1;
        $this->postJson('/api/licencias', ['facturaId' => $eliminada->facturaId, 'libroId' => $otroLibro])
            ->assertUnprocessable()->assertJsonValidationErrors(['libroId']);
    }

    public function test_avance_revocar_acceso_reactivar_y_eliminar(): void
    {
        $id = $this->activa()->licenciaLecturaId;

        $this->putJson("/api/licencias/{$id}", ['paginaActual' => 240, 'porcentajeAvance' => 100])
            ->assertOk()->assertJsonPath('data.etapaLectura', LicenciaLectura::TERMINADO)
            ->assertJsonPath('data.porcentajeAvance', '100.00');
        $this->putJson("/api/licencias/{$id}", ['paginaActual' => -1, 'porcentajeAvance' => 101])
            ->assertUnprocessable()->assertJsonValidationErrors(['paginaActual', 'porcentajeAvance']);

        $this->postJson("/api/licencias/{$id}/acceso")->assertOk();
        $this->assertNotNull(LicenciaLectura::find($id)->fechaUltimoAcceso);

        $this->deleteJson("/api/licencias/{$id}")->assertUnprocessable(); // activa
        $this->postJson("/api/licencias/{$id}/revocar")->assertOk()->assertJsonPath('data.estado.codigo', EstadoLicencia::REVOCADA);
        $this->postJson("/api/licencias/{$id}/acceso")->assertForbidden();
        $this->putJson("/api/licencias/{$id}", ['paginaActual' => 1, 'porcentajeAvance' => 1])->assertUnprocessable();

        $this->postJson("/api/licencias/{$id}/reactivar")->assertOk()->assertJsonPath('data.estado.codigo', EstadoLicencia::ACTIVA);
        $this->postJson("/api/licencias/{$id}/revocar")->assertOk();
        $this->deleteJson("/api/licencias/{$id}")->assertNoContent();
        $this->getJson("/api/licencias/{$id}")->assertNotFound();
    }

    public function test_no_reactiva_si_la_factura_se_anulo(): void
    {
        $licencia = LicenciaLectura::where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->whereHas('factura.orden.estado', fn ($q) => $q->where('codigo', 'FACTURADA'))->firstOrFail();
        $this->postJson("/api/facturas/{$licencia->facturaId}/anular", ['motivoAnulacion' => 'Devolución del cliente'])->assertOk();
        $this->assertSame(EstadoLicencia::idDe(EstadoLicencia::REVOCADA), $licencia->fresh()->estadoLicenciaId);

        $this->postJson("/api/licencias/{$licencia->licenciaLecturaId}/reactivar")
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }
}
