<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Libro;
use App\Models\LicenciaLectura;
use App\Models\OrdenVenta;
use App\Models\PagoSimulado;
use App\Models\User;
use App\Services\ComprasDigitales;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PagoSimuladoTest extends TestCase
{
    use RefreshDatabase;

    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
        $this->cliente = User::where('email', 'cliente@book.test')->firstOrFail();
        $this->actingAs($this->cliente);
    }

    /** Crea un pedido pendiente con un libro por el flujo real del carrito. */
    private function pedido(string $modalidad): OrdenVenta
    {
        $libro = $modalidad === 'DIGITAL'
            ? Libro::whereHas('formato', fn ($q) => $q->where('permiteDigital', true))
                ->whereNotIn('libroId', app(ComprasDigitales::class)->de($this->cliente)['propias']->keys())
                ->whereNotIn('libroId', app(ComprasDigitales::class)->de($this->cliente)['enCurso']->keys())->firstOrFail()
            : Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->where('existenciasFisicas', '>=', 2)->firstOrFail();

        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => $modalidad])->assertSessionHasNoErrors();
        $respuesta = $this->post('/carrito/pedido', ['direccionEnvio' => 'Barrio Centro, Choluteca']);
        $orden = OrdenVenta::orderByDesc('ordenVentaId')->firstOrFail();
        $respuesta->assertRedirect(route('pago.show', $orden->ordenVentaId));

        return $orden;
    }

    private function pagar(OrdenVenta $orden, string $numero)
    {
        return $this->post(route('pago.store', $orden->ordenVentaId), ['numero' => $numero, 'nombre' => 'Cliente de Prueba', 'vence' => '12/'.(date('y') + 2), 'cvv' => '123']);
    }

    public function test_pago_aprobado_confirma_factura_y_activa_lo_digital(): void
    {
        $orden = $this->pedido('DIGITAL');
        $this->get(route('pago.show', $orden->ordenVentaId))->assertOk()->assertSee('Tarjetas de prueba')->assertSee('Pagar L');

        $this->pagar($orden, '4242 4242 4242 4242')->assertRedirect(route('estanteria.biblioteca'));

        $pago = PagoSimulado::firstOrFail();
        $this->assertSame(PagoSimulado::APROBADO, $pago->resultado);
        $this->assertSame('4242', $pago->ultimosCuatro);
        $this->assertSame('Visa', $pago->marca);
        $this->assertSame(EstadoOrden::FACTURADA, $orden->fresh('estado')->estado->codigo);
        $this->assertSame(EstadoFactura::PAGADA, $pago->factura->estado->codigo);
        $this->assertTrue(LicenciaLectura::where('facturaId', $pago->facturaId)->exists());
        $this->assertStringNotContainsString('4242424242424242', json_encode($pago->getAttributes()));
    }

    public function test_pago_rechazado_deja_el_pedido_pendiente(): void
    {
        $orden = $this->pedido('FISICA');
        $existencias = $orden->detalles()->first()->libro->existenciasFisicas;

        $this->pagar($orden, '4000000000000002')->assertRedirect(route('pago.show', $orden->ordenVentaId))
            ->assertSessionHas('pago_rechazado');

        $this->assertSame(PagoSimulado::RECHAZADO, PagoSimulado::firstOrFail()->resultado);
        $this->assertSame(EstadoOrden::PENDIENTE, $orden->fresh('estado')->estado->codigo);
        $this->assertSame($existencias, $orden->detalles()->first()->libro->fresh()->existenciasFisicas);

        // Puede reintentar con otra tarjeta.
        $this->pagar($orden, '5555555555554444')->assertRedirect(route('pedidos.index'));
        $this->assertSame(EstadoOrden::FACTURADA, $orden->fresh('estado')->estado->codigo);
        $this->assertSame('Mastercard', PagoSimulado::orderByDesc('pagoSimuladoId')->first()->marca);
    }

    public function test_valida_formato_luhn_y_vencimiento(): void
    {
        $orden = $this->pedido('FISICA');

        $this->pagar($orden, '4242424242424241')->assertSessionHasErrors('numero');
        $this->post(route('pago.store', $orden->ordenVentaId), ['numero' => '4242424242424242', 'nombre' => 'Ana', 'vence' => '01/20', 'cvv' => '12'])
            ->assertSessionHasErrors(['vence', 'cvv']);
        $this->assertSame(0, PagoSimulado::count());
    }

    public function test_no_se_paga_un_pedido_ajeno_ni_uno_ya_pagado(): void
    {
        $orden = $this->pedido('FISICA');
        $this->pagar($orden, '4242424242424242');

        $this->get(route('pago.show', $orden->ordenVentaId))->assertRedirect(route('pedidos.index'));
        $this->pagar($orden, '4242424242424242')->assertSessionHasErrors('pago');

        $otra = User::factory()->cliente()->create();
        $this->actingAs($otra)->get(route('pago.show', $orden->ordenVentaId))->assertNotFound();
    }

    public function test_el_panel_del_administrador_muestra_ventas_y_mas_vendidos(): void
    {
        $this->pedido('FISICA');
        $this->pagar(OrdenVenta::orderByDesc('ordenVentaId')->firstOrFail(), '4242424242424242');

        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail())
            ->get('/inicio')->assertOk()->assertSee('Ventas por mes')->assertSee('Libros más vendidos')->assertSee('Ver los datos en una tabla');
    }

    public function test_las_portadas_tienen_miniatura(): void
    {
        Storage::disk('local')->put('portadas/prueba.jpg', file_get_contents(base_path('tests/fixtures/portada.jpg')));
        $libro = Libro::firstOrFail();
        $libro->forceFill(['rutaPortada' => 'portadas/prueba.jpg'])->saveQuietly();

        $this->get("/portadas/{$libro->libroId}?m=1")->assertOk();
        Storage::disk('local')->assertExists('portadas/mini/prueba.jpg');
        [$ancho] = getimagesizefromstring(Storage::disk('local')->get('portadas/mini/prueba.jpg'));
        $this->assertLessThanOrEqual(420, $ancho);
        $this->assertGreaterThan(0, $ancho);
    }
}
