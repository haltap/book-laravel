<?php

namespace Tests\Feature;

use App\Models\Proveedor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodigoProveedorTest extends TestCase
{
    use RefreshDatabase;

    public function test_al_crear_un_proveedor_se_puede_generar_el_codigo(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());

        $codigo = $this->getJson('/proveedores/codigo-nuevo')->assertOk()->json('valor');
        $this->assertMatchesRegularExpression('/^PRV-\d{3,}$/', $codigo);
        $this->assertFalse(Proveedor::withTrashed()->where('codigo', $codigo)->exists());

        $this->get('/proveedores/create')->assertOk()->assertSee('data-generar-destino="codigo"', false);
        $this->get('/proveedores/'.Proveedor::firstOrFail()->proveedorId.'/edit')->assertOk()->assertDontSee('data-generar', false);
    }
}
