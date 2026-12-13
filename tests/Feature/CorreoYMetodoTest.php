<?php

namespace Tests\Feature;

use App\Models\Catalogos\MetodoPago;
use App\Models\Cliente;
use App\Models\OrdenVenta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CorreoYMetodoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
    }

    public function test_el_correo_del_cliente_no_se_puede_cambiar_al_editar(): void
    {
        $cliente = Cliente::firstOrFail();

        $this->get("/clientes/{$cliente->clienteId}/edit")->assertOk()->assertSee('readonly', false);
        $this->put("/clientes/{$cliente->clienteId}", [
            'nombreCompleto' => 'Nombre Nuevo', 'correo' => 'otro@correo.test', 'estadoRegistroId' => $cliente->estadoRegistroId,
        ])->assertSessionHasNoErrors();

        $this->assertSame($cliente->correo, $cliente->fresh()->correo);
        $this->assertSame('Nombre Nuevo', $cliente->fresh()->nombreCompleto);
    }

    public function test_al_emitir_factura_viene_elegido_el_efectivo(): void
    {
        $efectivo = MetodoPago::idDe(MetodoPago::EFECTIVO);
        $orden = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', 'CONFIRMADA'))->first();
        if (! $orden) {
            $orden = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', 'PENDIENTE'))->firstOrFail();
            $this->patch("/ordenes/{$orden->ordenVentaId}/estado", ['estado' => 'CONFIRMADA'])->assertSessionHasNoErrors();
        }

        $html = $this->get('/facturas/create?orden='.$orden->ordenVentaId)->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<option value="'.$efectivo.'"\s+selected/', $html);
    }
}
