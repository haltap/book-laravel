<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoLicencia;
use App\Models\LicenciaLectura;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LicenciaWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->withoutVite();
        $this->seed();
        $this->actingAs(User::firstOrFail());
    }

    private function activa(): LicenciaLectura
    {
        return LicenciaLectura::with('libro')->where('estadoLicenciaId', EstadoLicencia::idDe(EstadoLicencia::ACTIVA))
            ->orderBy('licenciaLecturaId')->firstOrFail();
    }

    public function test_exige_sesion(): void
    {
        auth()->logout();
        $this->get('/licencias')->assertRedirect('/login');
        $this->get('/licencias/1/archivo')->assertRedirect('/login');
    }

    public function test_listado_y_tabla_ajax(): void
    {
        $this->get('/licencias?etapa=EN_PROGRESO&per_page=10')->assertOk()->assertSee('Licencias de lectura')->assertSee('etapa=EN_PROGRESO', false);
        $this->get('/licencias?q=zzzz', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('No se encontraron licencias')->assertDontSee('<html', false);
    }

    public function test_lector_protegido_sirve_el_pdf_solo_con_licencia_activa(): void
    {
        $licencia = $this->activa();
        Storage::disk('local')->assertExists($licencia->libro->rutaArchivoDigital);

        $this->get("/licencias/{$licencia->licenciaLecturaId}/leer")->assertOk()->assertSee('Lector virtual');
        $this->assertNotNull($licencia->fresh()->fechaUltimoAcceso);
        $archivo = $this->get("/licencias/{$licencia->licenciaLecturaId}/archivo")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $archivo->streamedContent());

        $this->post("/licencias/{$licencia->licenciaLecturaId}/revocar")->assertSessionHas('status');
        $this->get("/licencias/{$licencia->licenciaLecturaId}/leer")->assertForbidden();
        $this->get("/licencias/{$licencia->licenciaLecturaId}/archivo")->assertForbidden();
    }

    public function test_otorgar_y_registrar_avance_desde_pantallas(): void
    {
        $eliminada = LicenciaLectura::onlyTrashed()->firstOrFail();
        $this->get('/licencias/create')->assertOk()->assertSee($eliminada->libro->titulo);

        $this->post('/licencias', ['compra' => "{$eliminada->facturaId}-{$eliminada->libroId}"])->assertSessionHas('status');
        $this->assertFalse($eliminada->fresh()->trashed());

        $id = $eliminada->licenciaLecturaId;
        $this->get("/licencias/{$id}")->assertOk()->assertSee('Abrir lector');
        $this->get("/licencias/{$id}/edit")->assertOk();
        $this->put("/licencias/{$id}", ['paginaActual' => 30, 'porcentajeAvance' => 25, 'desde_lector' => 1])
            ->assertRedirect("/licencias/{$id}/leer");
        $this->assertSame('25.00', $eliminada->fresh()->porcentajeAvance);

        $this->from("/licencias/{$id}/edit")->put("/licencias/{$id}", ['porcentajeAvance' => 140])
            ->assertRedirect("/licencias/{$id}/edit")->assertSessionHasErrors(['paginaActual', 'porcentajeAvance']);
    }
}
