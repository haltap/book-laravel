<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\Factura;
use App\Models\User;
use App\Services\CarritoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EliminarClienteTest extends TestCase
{
    use RefreshDatabase;

    public function test_eliminar_un_cliente_borra_su_cuenta_y_libera_el_correo(): void
    {
        $this->seed();
        Storage::fake('local');
        $admin = User::where('email', 'admin@book.test')->firstOrFail();
        $this->actingAs($admin);

        $usuario = User::factory()->cliente()->create(['email' => 'se.va@correo.test', 'foto' => 'fotos/x.png']);
        Storage::disk('local')->put('fotos/x.png', 'x');
        $ficha = app(CarritoService::class)->fichaCliente($usuario);
        $facturas = Factura::count();

        $this->delete('/clientes/'.$ficha->clienteId)->assertSessionHasNoErrors();

        $this->assertSoftDeleted($ficha);
        $this->assertNull(User::find($usuario->id));
        Storage::disk('local')->assertMissing('fotos/x.png');
        $this->assertSame($facturas, Factura::count());

        // Con el mismo correo empieza de cero, con otra ficha.
        $nuevo = User::factory()->cliente()->create(['email' => 'se.va@correo.test']);
        $this->assertNotSame($ficha->clienteId, app(CarritoService::class)->fichaCliente($nuevo)->clienteId);
        $this->assertSame(1, Cliente::where('correo', 'se.va@correo.test')->count());
        $this->assertNotNull($admin->fresh());
    }
}
