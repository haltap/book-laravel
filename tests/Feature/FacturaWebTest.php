<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoFactura;
use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\MetodoPago;
use App\Models\Factura;
use App\Models\OrdenVenta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FacturaWebTest extends TestCase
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
        $this->get('/facturas')->assertRedirect('/login');
    }

    public function test_listado_filtros_y_tabla_ajax(): void
    {
        $this->get('/facturas?estado=PAGADA&per_page=10')->assertOk()->assertSee('Facturación')->assertSee('Pagada');
        $this->get('/facturas?q=zzzz', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()->assertSee('No se encontraron facturas')->assertDontSee('<html', false);
    }

    public function test_emitir_pagar_y_anular_desde_pantallas(): void
    {
        $orden = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', EstadoOrden::CONFIRMADA))->firstOrFail();

        $this->get("/ordenes/{$orden->ordenVentaId}")->assertSee('Emitir factura');
        $this->get("/facturas/create?orden={$orden->ordenVentaId}")->assertOk()->assertSee($orden->numeroOrden);

        $this->post('/facturas', ['ordenVentaId' => $orden->ordenVentaId, 'metodoPagoId' => MetodoPago::idDe(MetodoPago::EFECTIVO), 'descuento' => '0'])
            ->assertSessionHas('status');
        $factura = Factura::latest('facturaId')->firstOrFail();
        $this->get("/facturas/{$factura->facturaId}")->assertOk()->assertSee($factura->numeroFactura)->assertSee('ISV (15 %)');

        $this->post("/facturas/{$factura->facturaId}/pagar", ['montoRecibido' => '99999'])->assertRedirect("/facturas/{$factura->facturaId}");
        $this->assertSame(EstadoFactura::PAGADA, $factura->fresh()->estado->codigo);

        $this->from("/facturas/{$factura->facturaId}")->post("/facturas/{$factura->facturaId}/anular", ['motivoAnulacion' => ''])
            ->assertSessionHasErrors('motivoAnulacion');
        $this->post("/facturas/{$factura->facturaId}/anular", ['motivoAnulacion' => 'Pedido duplicado'])->assertSessionHas('status');
        $this->assertSame(EstadoOrden::CANCELADA, $orden->fresh()->estado->codigo);

        $this->delete("/facturas/{$factura->facturaId}")->assertRedirect('/facturas');
    }

    public function test_corregir_solo_facturas_emitidas(): void
    {
        $emitida = Factura::whereHas('estado', fn ($q) => $q->where('codigo', EstadoFactura::EMITIDA))->firstOrFail();
        $this->get("/facturas/{$emitida->facturaId}/edit")->assertOk();
        $this->put("/facturas/{$emitida->facturaId}", ['metodoPagoId' => MetodoPago::idDe(MetodoPago::TRANSFERENCIA), 'rtnIdentidadCliente' => ''])
            ->assertRedirect("/facturas/{$emitida->facturaId}");

        $pagada = Factura::whereHas('estado', fn ($q) => $q->where('codigo', EstadoFactura::PAGADA))->firstOrFail();
        $this->get("/facturas/{$pagada->facturaId}/edit")->assertRedirect("/facturas/{$pagada->facturaId}");
    }
}
