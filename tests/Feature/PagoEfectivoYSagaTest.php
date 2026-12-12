<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Factura;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Pago en efectivo, saga opcional con tomo dependiente y teléfono opcional del registro. */
class PagoEfectivoYSagaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
    }

    private function pedidoFisico(): OrdenVenta
    {
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail());
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->where('existenciasFisicas', '>=', 2)->firstOrFail();
        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])->assertSessionHasNoErrors();
        $this->post('/carrito/pedido', ['direccionEnvio' => 'Barrio Centro, Choluteca']);

        return OrdenVenta::orderByDesc('ordenVentaId')->firstOrFail();
    }

    public function test_la_pantalla_de_pago_ofrece_tarjeta_y_efectivo(): void
    {
        $orden = $this->pedidoFisico();
        $this->get(route('pago.show', $orden->ordenVentaId))->assertOk()->assertSee('Tarjeta')->assertSee('Efectivo')->assertSee('name="metodo"', false);
    }

    public function test_el_efectivo_confirma_el_pedido_sin_facturar(): void
    {
        $orden = $this->pedidoFisico();
        $this->post(route('pago.store', $orden->ordenVentaId), ['metodo' => 'EFECTIVO'])->assertRedirect(route('pedidos.index'));

        $this->assertSame(EstadoOrden::CONFIRMADA, $orden->fresh('estado')->estado->codigo);
        $this->assertSame(0, $orden->fresh()->facturas()->count());
    }

    public function test_un_metodo_invalido_se_rechaza(): void
    {
        $orden = $this->pedidoFisico();
        $this->post(route('pago.store', $orden->ordenVentaId), ['metodo' => 'CHEQUE'])->assertSessionHasErrors('metodo');
        $this->assertSame(EstadoOrden::PENDIENTE, $orden->fresh('estado')->estado->codigo);
    }

    public function test_el_registro_guarda_el_telefono_opcional_y_lo_valida(): void
    {
        $datos = fn (array $x = []) => $x + ['name' => 'Ana Pérez', 'email' => 'ana'.random_int(1, 9999).'@correo.test', 'password' => 'Clave2026abcd', 'password_confirmation' => 'Clave2026abcd', 'foto' => UploadedFile::fake()->image('a.png', 300, 300)];

        $this->post('/registro', $datos(['telefono' => 'abc']))->assertSessionHasErrors('telefono');
        $this->post('/registro', $datos(['telefono' => '+504 9999-8888']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', ['telefono' => '+504 9999-8888']);
    }

    public function test_sin_saga_se_limpia_el_tomo_y_la_ficha_no_muestra_la_seccion(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $libro = Libro::with('autores')->whereNotNull('saga')->firstOrFail();
        $this->get("/libros/{$libro->libroId}/edit")->assertOk()->assertSee('No aplica (sin saga)')->assertSee('data-depende-de', false);

        $this->put("/libros/{$libro->libroId}", [
            'isbn' => $libro->isbn, 'titulo' => $libro->titulo, 'categoriaId' => $libro->categoriaId, 'formatoLibroId' => $libro->formatoLibroId,
            'precioVenta' => $libro->precioVenta, 'editorial' => $libro->editorial ?? 'Ed', 'anioPublicacion' => $libro->anioPublicacion ?? 2020,
            'paginas' => $libro->paginas ?? 100, 'autores' => $libro->autores->pluck('autorId')->all(), 'saga' => '', 'numeroTomo' => 5,
        ])->assertSessionHasNoErrors();

        $libro->refresh();
        $this->assertNull($libro->saga);
        $this->assertNull($libro->numeroTomo);
        $this->get('/tienda/'.$libro->libroId)->assertOk()->assertDontSee('id="saga"', false);
    }

    private function facturaEfectivo(): Factura
    {
        $orden = $this->pedidoFisico();
        $this->post(route('pago.store', $orden->ordenVentaId), ['metodo' => 'EFECTIVO']);
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $this->post('/facturas', ['ordenVentaId' => $orden->ordenVentaId, 'metodoPagoId' => MetodoPago::idDe('EFECTIVO'), 'descuento' => '0'])->assertSessionHasNoErrors();

        return Factura::where('ordenVentaId', $orden->ordenVentaId)->firstOrFail();
    }

    public function test_pagar_en_efectivo_exige_el_monto_y_que_cubra_el_total(): void
    {
        $f = $this->facturaEfectivo();
        $this->get("/facturas/{$f->facturaId}")->assertOk()->assertSee('Cobro en efectivo')->assertSee('montoRecibido', false);

        $this->post("/facturas/{$f->facturaId}/pagar")->assertSessionHasErrors(['montoRecibido' => 'Indique el efectivo recibido para registrar el pago en efectivo.']);
        $this->post("/facturas/{$f->facturaId}/pagar", ['montoRecibido' => 'abc'])->assertSessionHasErrors('montoRecibido');
        $this->post("/facturas/{$f->facturaId}/pagar", ['montoRecibido' => '1.00'])->assertSessionHasErrors('montoRecibido');
        $this->assertSame('EMITIDA', $f->fresh('estado')->estado->codigo);

        $total = (float) $f->total;
        $this->post("/facturas/{$f->facturaId}/pagar", ['montoRecibido' => number_format($total + 50, 2, '.', '')])->assertSessionHasNoErrors();
        $f->refresh();
        $this->assertSame('PAGADA', $f->estado->codigo);
        $this->assertEqualsWithDelta($total + 50, (float) $f->montoRecibido, 0.001);
        $this->get("/facturas/{$f->facturaId}")->assertSee('Cambio entregado');
    }

    public function test_los_listados_operativos_ya_no_ofrecen_por_pagina(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        foreach (['/ordenes', '/facturas', '/reposiciones', '/licencias', '/seguimientos', '/libros', '/etiquetas'] as $ruta) {
            $this->get($ruta)->assertOk()->assertDontSee('Por página');
        }
    }
}
