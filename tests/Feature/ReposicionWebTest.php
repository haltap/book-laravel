<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\ReposicionInventario;
use App\Models\User;
use Database\Seeders\ReposicionesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReposicionWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
        $this->actingAs(User::firstOrFail());
    }

    public function test_exige_sesion(): void
    {
        auth()->logout();
        $this->get('/reposiciones')->assertRedirect('/login');
    }

    public function test_listado_filtros_y_tabla_ajax(): void
    {
        $this->get('/reposiciones?estado=CONFIRMADA&per_page=10')->assertOk()->assertSee('Reposición de inventario')->assertSee('estado=CONFIRMADA', false);
        $this->get('/reposiciones?q=zzzz', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('No se encontraron entradas')->assertDontSee('<html', false);
    }

    public function test_crear_confirmar_y_anular_desde_pantallas(): void
    {
        $libro = Libro::where('titulo', 'El vampiro')->firstOrFail();
        $this->get('/reposiciones/create')->assertOk()->assertDontSee('Bases de datos con MySQL'); // solo físicos

        $this->post('/reposiciones', [
            'proveedorId' => Proveedor::orderBy('proveedorId')->firstOrFail()->proveedorId,
            'libroId' => $libro->libroId,
            'cantidadRecibida' => 5,
            'costoUnitario' => 100,
            'numeroDocumentoProveedor' => 'FP-WEB-1',
            'fechaRecepcion' => now()->toDateString(),
        ])->assertSessionHas('status');
        $entrada = ReposicionInventario::latest('reposicionInventarioId')->firstOrFail();

        $this->get("/reposiciones/{$entrada->reposicionInventarioId}")->assertOk()->assertSee($entrada->numeroEntrada)->assertSee('Confirmar entrada');
        $this->get("/reposiciones/{$entrada->reposicionInventarioId}/edit")->assertOk();

        $this->post("/reposiciones/{$entrada->reposicionInventarioId}/confirmar")->assertSessionHas('status');
        $this->assertSame($libro->existenciasFisicas + 5, $libro->fresh()->existenciasFisicas);
        $this->get("/reposiciones/{$entrada->reposicionInventarioId}/edit")->assertRedirect("/reposiciones/{$entrada->reposicionInventarioId}");

        $this->post("/reposiciones/{$entrada->reposicionInventarioId}/anular")->assertSessionHas('status');
        $this->delete("/reposiciones/{$entrada->reposicionInventarioId}")->assertRedirect('/reposiciones');
    }

    public function test_errores_de_validacion_en_formulario(): void
    {
        $this->from('/reposiciones/create')->post('/reposiciones', ['cantidadRecibida' => 0])
            ->assertRedirect('/reposiciones/create')
            ->assertSessionHasErrors(['proveedorId', 'libroId', 'cantidadRecibida']);
    }

    public function test_borrador_del_libro_agotado_existe(): void
    {
        $libro = Libro::where('titulo', ReposicionesSeeder::LIBRO_EN_BORRADOR)->firstOrFail();
        $this->assertSame(0, $libro->existenciasFisicas);
    }
}
