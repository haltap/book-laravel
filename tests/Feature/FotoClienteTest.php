<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FotoClienteTest extends TestCase
{
    use RefreshDatabase;

    public function test_solo_el_personal_ve_la_foto_de_un_cliente(): void
    {
        $this->seed();
        Storage::fake('local');
        $cliente = User::where('email', 'cliente@book.test')->firstOrFail();
        $admin = User::where('email', 'admin@book.test')->firstOrFail();
        $ruta = "/clientes/{$cliente->clienteId}/foto";

        // Sin foto se muestran las iniciales.
        $cliente->forceFill(['foto' => null])->save();
        $this->actingAs($admin)->get($ruta)->assertNotFound();
        $this->get('/clientes/'.$cliente->clienteId)->assertOk()->assertSee('avatar-inicial', false);

        $cliente->forceFill(['foto' => UploadedFile::fake()->image('yo.jpg')->store('fotos', 'local')])->save();
        $this->actingAs($admin)->get($ruta)->assertOk();
        $this->get('/clientes/'.$cliente->clienteId)->assertOk()->assertSee($ruta, false);
        $this->get('/clientes?q=Prueba')->assertOk()->assertSee($ruta, false);

        $this->actingAs($cliente)->get($ruta)->assertForbidden();
    }
}
