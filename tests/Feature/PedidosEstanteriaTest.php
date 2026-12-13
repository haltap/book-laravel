<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use App\Services\ComprasDigitales;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Mis pedidos (filtros, cancelación propia) y estantería (libros físicos, permisos). */
class PedidosEstanteriaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail());
    }

    private function pedidoPendiente(): OrdenVenta
    {
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->where('existenciasFisicas', '>=', 2)->firstOrFail();
        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])->assertSessionHasNoErrors();
        $this->post('/carrito/pedido', ['direccionEnvio' => 'Barrio Centro, Choluteca']);

        return OrdenVenta::orderByDesc('ordenVentaId')->firstOrFail();
    }

    public function test_el_cliente_cancela_su_pedido_pendiente_sin_tocar_existencias(): void
    {
        $orden = $this->pedidoPendiente();
        $existencias = Libro::find($orden->detalles()->first()->libroId)->existenciasFisicas;

        $this->get('/mis-pedidos')->assertOk()->assertSee('Cancelar pedido')->assertSee('data-confirmar', false)->assertSee('data-pedido-alternar', false);
        $this->post("/mis-pedidos/{$orden->ordenVentaId}/cancelar")->assertRedirect()->assertSessionHas('status');

        $this->assertSame(EstadoOrden::CANCELADA, $orden->fresh('estado')->estado->codigo);
        $this->assertSame($existencias, Libro::find($orden->detalles()->first()->libroId)->existenciasFisicas);
        $this->post("/mis-pedidos/{$orden->ordenVentaId}/cancelar")->assertSessionHasErrors('pedido');
    }

    public function test_no_se_cancela_un_pedido_ajeno_ni_uno_ya_confirmado(): void
    {
        $orden = $this->pedidoPendiente();
        $this->post(route('pago.store', $orden->ordenVentaId), ['metodo' => 'EFECTIVO']);
        $this->post("/mis-pedidos/{$orden->ordenVentaId}/cancelar")->assertSessionHasErrors('pedido');
        $this->assertSame(EstadoOrden::CONFIRMADA, $orden->fresh('estado')->estado->codigo);

        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail())->post("/mis-pedidos/{$orden->ordenVentaId}/cancelar")->assertForbidden();
    }

    public function test_el_filtro_de_estado_conserva_los_parametros_y_valida(): void
    {
        $orden = $this->pedidoPendiente();
        $this->get('/mis-pedidos?estado=por_pagar')->assertOk()->assertSee($orden->numeroOrden);
        $this->get('/mis-pedidos?estado=entregados')->assertOk()->assertDontSee($orden->numeroOrden);
        $this->get('/mis-pedidos?estado=INVENTADO')->assertSessionHasErrors('estado');
    }

    public function test_la_estanteria_muestra_los_libros_fisicos_de_pedidos_confirmados(): void
    {
        $orden = $this->pedidoPendiente();
        $titulo = $orden->detalles()->first()->libro->titulo;
        $this->get('/mi-estanteria')->assertOk()->assertDontSee('Reservado');

        $this->post(route('pago.store', $orden->ordenVentaId), ['metodo' => 'EFECTIVO']);
        $this->get('/mi-estanteria')->assertOk()->assertSee('Reservado')->assertSee($titulo);
    }

    public function test_la_biblioteca_filtra_por_saga_y_valida_el_orden(): void
    {
        $this->get('/mi-biblioteca?orden=saga')->assertOk();
        $this->get('/mi-biblioteca?orden=raro')->assertSessionHasErrors('orden');
    }

    public function test_un_pedido_solo_digital_no_muestra_envio_ni_entrega(): void
    {
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteDigital', true))
            ->whereNotIn('libroId', app(ComprasDigitales::class)->de(auth()->user())['propias']->keys())
            ->whereNotIn('libroId', app(ComprasDigitales::class)->de(auth()->user())['enCurso']->keys())->firstOrFail();
        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'DIGITAL'])->assertSessionHasNoErrors();
        $this->post('/carrito/pedido', ['direccionEnvio' => 'Barrio Centro, Choluteca']);

        $this->get('/mis-pedidos')->assertOk()->assertSee('<span>Disponible</span>', false)->assertDontSee('<span>Enviado</span>', false)->assertDontSee('<span>Entregado</span>', false);
    }

    public function test_la_barra_del_cliente_muestra_contadores_y_accesos(): void
    {
        $this->get('/mis-pedidos')->assertOk()
            ->assertSee('#t-favoritos', false)->assertSee('#t-deseados', false)->assertSee('data-menu-boton', false)->assertSee('aria-current="page"', false)
            ->assertDontSee('por pagar</span></span>', false);

        $this->pedidoPendiente();
        $this->get('/mi-estanteria')->assertOk()->assertSee('contador-nav-aviso', false)->assertSee('por pagar', false);
    }
}
