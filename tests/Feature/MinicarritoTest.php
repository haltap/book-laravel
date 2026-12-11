<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MinicarritoTest extends TestCase
{
    use RefreshDatabase;

    private const AJAX = ['X-Requested-With' => 'XMLHttpRequest', 'Accept' => 'application/json'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_el_panel_agrega_cambia_y_elimina_sin_salir_de_la_pagina(): void
    {
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->where('existenciasFisicas', '>', 1)->firstOrFail();
        $clave = "{$libro->libroId}-FISICA";
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail());

        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'], self::AJAX)
            ->assertOk()->assertSee('data-cantidad="1"', false)->assertSee('Finalizar compra')->assertDontSee('<html', false);
        $this->patch("/carrito/{$clave}", ['cantidad' => 2], self::AJAX)->assertOk()->assertSee('data-cantidad="2"', false);
        $this->patch("/carrito/{$clave}", ['cantidad' => $libro->existenciasFisicas + 1], self::AJAX)
            ->assertStatus(422)->assertJsonValidationErrors('carrito');
        $this->patch("/carrito/{$clave}", ['cantidad' => 0], self::AJAX)->assertStatus(422);
        $this->patch('/carrito/999999-FISICA', ['cantidad' => 1], self::AJAX)->assertStatus(422);
        $this->assertSame([$clave => 2], session('carrito'));

        // Sin JavaScript sigue redirigiendo a la página del carrito.
        $this->patch("/carrito/{$clave}", ['cantidad' => 1])->assertRedirect(route('carrito.index'));
        $this->delete("/carrito/{$clave}", [], self::AJAX)->assertOk()->assertSee('Su carrito está vacío.');
    }

    public function test_el_visitante_ve_el_panel_con_invitacion_a_entrar(): void
    {
        $this->get('/')->assertOk()->assertSee('id="minicarrito"', false)->assertSee('Inicie sesión para usar su carrito.')
            ->assertDontSee('data-carrito>', false);
        $this->patch('/carrito/1-FISICA', ['cantidad' => 1])->assertRedirect('/login');
    }
}
