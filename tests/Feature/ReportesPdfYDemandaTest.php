<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Reportes en PDF (solo ADMIN) y panel de demanda de favoritos / lista de espera. */
class ReportesPdfYDemandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@book.test')->firstOrFail();
    }

    public function test_cada_tipo_de_reporte_se_descarga_como_pdf(): void
    {
        foreach (['ventas', 'libros', 'autores', 'inventario', 'ejecutivo'] as $tipo) {
            $respuesta = $this->actingAs($this->admin())->get("/reportes/pdf/{$tipo}?desde=2026-01-01&hasta=2026-12-31&formato=TODOS");

            $respuesta->assertOk()->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $respuesta->getContent(), "El reporte {$tipo} no es un PDF");
            $this->assertStringContainsString('attachment; filename=reporte-'.$tipo.'-', $respuesta->headers->get('content-disposition'));
            if ($tipo === 'ejecutivo' && getenv('VOLCAR_PDF')) {
                file_put_contents(getenv('VOLCAR_PDF'), $respuesta->getContent());
            }
        }
    }

    public function test_tipo_desconocido_filtros_invalidos_y_clientes(): void
    {
        $this->actingAs($this->admin())->get('/reportes/pdf/secreto')->assertNotFound();

        $this->actingAs($this->admin())->get('/reportes/pdf/ventas?desde=2026-05-01&hasta=2026-01-01')
            ->assertRedirect();

        $cliente = User::where('email', '!=', 'admin@book.test')->whereHas('cliente')->first() ?? User::factory()->create();
        $this->actingAs($cliente)->get('/reportes/pdf/ventas')->assertForbidden();
        auth()->logout();
        $this->get('/reportes/pdf/ventas')->assertRedirect('/login');
    }

    public function test_la_pantalla_de_reportes_ofrece_los_cinco_pdf_con_los_filtros(): void
    {
        $this->actingAs($this->admin())->get('/reportes?formato=DIGITAL')->assertOk()
            ->assertSee('Reportes en PDF')->assertSee('Reporte ejecutivo completo')
            ->assertSee('reportes/pdf/ventas?formato=DIGITAL', false);
    }

    public function test_el_panel_de_demanda_muestra_ranking_de_espera_y_favoritos(): void
    {
        $this->actingAs($this->admin())->get('/seguimientos')->assertOk()
            ->assertSee('Libros más esperados')->assertSee('Más guardados en favoritos')
            ->assertSee('Clientes esperando')->assertSee('Crear reposición');
    }

    public function test_crear_reposicion_desde_el_ranking_preselecciona_el_libro(): void
    {
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->firstOrFail();

        $this->actingAs($this->admin())->get('/reposiciones/create?libro='.$libro->libroId)->assertOk()
            ->assertSee('value="'.$libro->libroId.'" selected', false);
    }

    public function test_el_selector_de_tema_y_el_script_temprano_estan_en_la_pagina(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('data-tema-alternar', false)->assertSee('aria-pressed="false"', false)
            ->assertSee("localStorage.getItem('book-tema')", false);
    }
}
