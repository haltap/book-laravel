<?php

namespace Tests\Feature;

use App\Models\Autor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoriaCodigoYNacimientoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
    }

    public function test_el_codigo_de_categoria_se_genera_con_el_nombre(): void
    {
        $codigo = $this->getJson('/categorias/codigo-nuevo?nombre='.urlencode('Ética y filosofía'))->assertOk()->json('valor');
        $this->assertStringStartsWith('CAT-ETI', $codigo);
        $this->getJson('/categorias/codigo-nuevo')->assertOk()->assertJsonPath('valor', 'CAT-001');
        $this->get('/categorias/create')->assertOk()->assertSee('data-generar-con="nombre"', false);
    }

    public function test_el_nacimiento_del_autor_se_elige_en_un_calendario(): void
    {
        $this->get('/autores/create')->assertOk()->assertSee('name="fechaNacimiento" type="date"', false);

        $this->post('/autores', ['nombreCompleto' => 'Autora de Prueba', 'fechaNacimiento' => '1970-05-20', 'activo' => 1])
            ->assertSessionHasNoErrors();
        $autor = Autor::where('nombreCompleto', 'Autora de Prueba')->firstOrFail();
        $this->assertSame(1970, (int) $autor->anioNacimiento);
        $this->get('/autores/'.$autor->autorId.'/edit')->assertOk()->assertSee('value="1970-05-20"', false);

        // Un autor del que solo se sabe el año lo conserva al guardar sin fecha.
        $autor->forceFill(['fechaNacimiento' => null, 'anioNacimiento' => 1899])->save();
        $this->put('/autores/'.$autor->autorId, ['nombreCompleto' => 'Autora de Prueba', 'fechaNacimiento' => '', 'activo' => 1])
            ->assertSessionHasNoErrors();
        $this->assertSame(1899, (int) $autor->fresh()->anioNacimiento);
    }
}
