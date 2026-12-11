<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrdenVentaWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function usuario(): User
    {
        return User::firstOrFail();
    }

    public function test_exige_sesion(): void
    {
        $this->get('/ordenes')->assertRedirect('/login');
    }

    public function test_listado_conserva_filtros_en_la_paginacion(): void
    {
        $this->actingAs($this->usuario())
            ->get('/ordenes?estado=PENDIENTE&per_page=10')
            ->assertOk()
            ->assertSee('Órdenes de venta')
            ->assertSee('estado=PENDIENTE', false)
            ->assertSee('per_page=10', false)
            ->assertSee('Mostrando');
    }

    public function test_peticion_ajax_devuelve_solo_la_tabla(): void
    {
        $this->actingAs($this->usuario())
            ->get('/ordenes?q=zzzz-no-existe', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertSee('No se encontraron órdenes')
            ->assertDontSee('<html', false);
    }

    public function test_filtro_invalido_regresa_con_error(): void
    {
        $this->actingAs($this->usuario())
            ->from('/ordenes')
            ->get('/ordenes?per_page=999')
            ->assertRedirect('/ordenes')
            ->assertSessionHasErrors('per_page');
    }

    public function test_crear_ver_confirmar_y_eliminar_desde_pantallas(): void
    {
        $libro = Libro::where('titulo', 'Prisión verde')->firstOrFail();
        $this->actingAs($this->usuario());

        $this->get('/ordenes/create')->assertOk()->assertSee('Nueva orden de venta');

        $respuesta = $this->post('/ordenes', [
            'clienteId' => Cliente::orderBy('clienteId')->firstOrFail()->clienteId,
            'direccionEnvio' => '',
            'detalles' => [
                ['libroId' => $libro->libroId, 'modalidadLibroId' => ModalidadLibro::idDe(ModalidadLibro::FISICA), 'cantidad' => 1, 'precioUnitario' => ''],
                ['libroId' => '', 'modalidadLibroId' => '', 'cantidad' => 1], // fila vacía del formulario
            ],
        ]);
        $orden = OrdenVenta::latest('ordenVentaId')->firstOrFail();
        $respuesta->assertRedirect("/ordenes/{$orden->ordenVentaId}")->assertSessionHas('status');
        $this->assertSame(1, $orden->detalles()->count());

        $this->get("/ordenes/{$orden->ordenVentaId}")->assertOk()->assertSee($orden->numeroOrden)->assertSee('Prisión verde');
        $this->get("/ordenes/{$orden->ordenVentaId}/edit")->assertOk();

        $this->patch("/ordenes/{$orden->ordenVentaId}/estado", ['estado' => EstadoOrden::CONFIRMADA])
            ->assertRedirect("/ordenes/{$orden->ordenVentaId}");
        $this->assertSame($libro->existenciasFisicas - 1, $libro->fresh()->existenciasFisicas);

        // Confirmada: ni editar ni eliminar.
        $this->get("/ordenes/{$orden->ordenVentaId}/edit")->assertRedirect("/ordenes/{$orden->ordenVentaId}");
        $this->delete("/ordenes/{$orden->ordenVentaId}")->assertSessionHasErrors('estado');

        $this->patch("/ordenes/{$orden->ordenVentaId}/estado", ['estado' => EstadoOrden::CANCELADA]);
        $this->delete("/ordenes/{$orden->ordenVentaId}")->assertRedirect('/ordenes');
        $this->assertSoftDeleted('ordenesVenta', ['ordenVentaId' => $orden->ordenVentaId], deletedAtColumn: 'fechaEliminacion');
    }

    public function test_formulario_sin_libros_muestra_errores(): void
    {
        $this->actingAs($this->usuario())
            ->from('/ordenes/create')
            ->post('/ordenes', ['clienteId' => '', 'detalles' => [['libroId' => '']]])
            ->assertRedirect('/ordenes/create')
            ->assertSessionHasErrors(['clienteId', 'detalles']);
    }

    public function test_formularios_incluyen_csrf(): void
    {
        $this->actingAs($this->usuario())->get('/ordenes/create')->assertSee('name="_token"', false);
    }
}
