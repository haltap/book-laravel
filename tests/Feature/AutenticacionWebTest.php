<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutenticacionWebTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Las pruebas no necesitan los archivos compilados de Vite.
        $this->withoutVite();
    }

    public function test_el_area_privada_redirige_al_login_sin_sesion(): void
    {
        $this->get('/inicio')->assertRedirect('/login');
        $this->get('/ordenes')->assertRedirect('/login');
    }

    public function test_el_login_incluye_la_animacion_de_bienvenida(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('class="con-splash"', false)
            ->assertSee('id="splash"', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertSee('data-splash-personaje', false)
            ->assertDontSee('splash-lema', false);
    }

    public function test_se_muestra_el_formulario_de_login(): void
    {
        $this->get('/login')->assertOk()->assertSee('Iniciar sesión');
    }

    public function test_login_valido_inicia_sesion_y_regenera_la_sesion(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);
        $this->get('/login');
        $idAnterior = session()->getId();

        $this->post('/login', ['email' => $usuario->email, 'password' => 'secreto123'])
            ->assertRedirect(route('inicio'));

        $this->assertAuthenticatedAs($usuario);
        $this->assertNotSame($idAnterior, session()->getId());
        $this->get('/inicio')->assertOk()->assertSee($usuario->name);
    }

    public function test_login_invalido_muestra_error_y_no_autentica(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $this->from('/login')
            ->post('/login', ['email' => $usuario->email, 'password' => 'incorrecta'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_web_limita_a_seis_intentos_por_minuto(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/login', ['email' => 'nadie@book.test', 'password' => 'x']);
        }

        $this->post('/login', ['email' => 'nadie@book.test', 'password' => 'x'])->assertStatus(429);
    }

    public function test_usuario_con_sesion_no_ve_el_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/inicio');
    }

    public function test_logout_cierra_la_sesion(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_cinco_fallos_bloquean_la_cuenta_un_rato(): void
    {
        $usuario = User::factory()->create(['password' => 'Secreto2026abc']);

        foreach (range(1, 5) as $_) {
            $this->post('/login', ['email' => $usuario->email, 'password' => 'incorrecta'])->assertSessionHasErrors('email');
        }

        // Aun con la contraseña correcta, la cuenta queda bloqueada.
        $this->post('/login', ['email' => $usuario->email, 'password' => 'Secreto2026abc'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('Demasiados intentos', session('errors')->first('email'));
    }
}
