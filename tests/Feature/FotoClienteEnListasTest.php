<?php

namespace Tests\Feature;

use App\Models\Factura;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FotoClienteEnListasTest extends TestCase
{
    use RefreshDatabase;

    public function test_las_listas_muestran_la_foto_del_cliente_que_tiene_una(): void
    {
        $this->seed();
        $factura = Factura::with('orden')->latest('facturaId')->firstOrFail();
        $clienteId = $factura->orden->clienteId;
        $cuenta = User::where('email', 'cliente@book.test')->firstOrFail();
        User::where('clienteId', $clienteId)->whereKeyNot($cuenta->getKey())->update(['clienteId' => null]);
        $cuenta->forceFill(['clienteId' => $clienteId, 'foto' => 'fotos/prueba.jpg'])->save();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());

        foreach (['/ordenes', '/facturas'] as $ruta) {
            $this->get($ruta)->assertOk()->assertSee('clientes/'.$clienteId.'/foto', false);
        }
    }
}
