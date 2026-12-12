<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use App\Support\Busqueda;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusquedaFiltrosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::firstOrFail());
    }

    public function test_normaliza_espacios_y_separa_palabras(): void
    {
        $this->assertSame('uno dos tres', Busqueda::normalizar("  uno \t dos\n  tres "));
        $this->assertSame(['uno', 'dos'], Busqueda::palabras('  uno   dos '));
        $this->assertCount(Busqueda::MAX_PALABRAS, Busqueda::palabras('a b c d e f g h'));
    }

    public function test_busca_palabras_en_campos_distintos_sin_importar_espacios(): void
    {
        $libro = Libro::with('autores', 'categoria')->whereHas('autores')->firstOrFail();
        $palabra = explode(' ', $libro->titulo)[0];
        $autor = explode(' ', $libro->autores->first()->nombreCompleto)[0];

        $this->get('/libros?q='.urlencode("  {$autor}   {$palabra} "))
            ->assertOk()->assertSee($libro->titulo, false);
        $this->get('/libros?q='.urlencode($libro->categoria->nombre.' '.$palabra))
            ->assertOk()->assertSee($libro->titulo, false);
    }

    public function test_fechas_invertidas_se_intercambian_y_el_orden_es_valido(): void
    {
        $this->get('/facturas?fecha_desde=2026-12-31&fecha_hasta=2026-01-01')->assertOk()->assertSee('name="fecha_desde" value="2026-01-01"', false);
        $this->get('/facturas?orden=mayor')->assertOk();
        $this->get('/facturas?orden=inventado')->assertSessionHasErrors('orden');
        $this->get('/reportes?desde=2026-12-31&hasta=2026-01-01')->assertOk();
    }

    public function test_sin_resultados_ofrece_limpiar_filtros_y_resumen(): void
    {
        $this->get('/libros?q=zzzzzzzz')->assertOk()
            ->assertSee('data-list-limpiar', false)->assertSee('Limpiar filtros')->assertSee('aria-live="polite"', false);
        $this->get('/ordenes?orden=antiguas&per_page=10')->assertOk()->assertSee('data-chips', false);
    }
}
