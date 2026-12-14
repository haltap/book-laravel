<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubidaConProgresoTest extends TestCase
{
    use RefreshDatabase;

    public function test_al_subir_con_barra_se_recibe_la_direccion_y_no_la_redireccion(): void
    {
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());

        $this->from('/libros/create')->post('/libros', [], ['X-Subida' => '1'])
            ->assertOk()->assertJsonPath('redirigir', url('/libros/create'))->assertSessionHasErrors('titulo');
        // Sin la barra, el formulario sigue redirigiendo como siempre.
        $this->from('/libros/create')->post('/libros', [])->assertRedirect('/libros/create');
    }
}
