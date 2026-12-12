<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccesoFormulariosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Mail::fake();
        $this->seed();
    }

    private function datos(array $cambios = []): array
    {
        return array_merge([
            'name' => 'Ana Nueva', 'email' => 'ana@correo.test', 'password' => 'Lectura2026', 'password_confirmation' => 'Lectura2026',
            'foto' => UploadedFile::fake()->image('yo.png', 200, 200),
        ], $cambios);
    }

    public function test_las_pantallas_marcan_los_obligatorios_y_ofrecen_la_vista_previa(): void
    {
        $this->get('/registro')->assertOk()->assertSee('data-avatar-img', false)->assertSee('(obligatorio)')
            ->assertSee('Mostrar contraseña')->assertSee('Crear cuenta')->assertSee('Iniciar sesión');
        $this->get('/login')->assertOk()->assertSee('(obligatorio)')->assertSee('id="splash"', false)->assertSee('Mostrar contraseña');
    }

    public function test_el_registro_exige_todos_los_campos_con_mensajes_en_espanol(): void
    {
        $this->post('/registro', [])->assertSessionHasErrors([
            'name' => 'Escriba su nombre completo.', 'email' => 'Escriba su correo electrónico.',
            'password' => 'Escriba una contraseña.', 'password_confirmation' => 'Repita la contraseña.', 'foto' => 'Suba una imagen de perfil.',
        ]);
        $this->post('/registro', $this->datos(['foto' => UploadedFile::fake()->image('chica.png', 40, 40)]))
            ->assertSessionHasErrors(['foto' => 'La imagen debe medir al menos 100 × 100 píxeles.']);
        $this->post('/registro', $this->datos(['foto' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]))->assertSessionHasErrors('foto');
        $this->post('/registro', $this->datos(['password_confirmation' => 'Otra2026abcd']))->assertSessionHasErrors(['password' => 'Las contraseñas no coinciden.']);
        $this->post('/registro', $this->datos(['name' => 'Al']))->assertSessionHasErrors('name');
        $this->assertSame(0, User::where('email', 'ana@correo.test')->count());
    }

    public function test_registro_normaliza_nombre_y_correo_y_conserva_lo_escrito_al_fallar(): void
    {
        $this->from('/registro')->post('/registro', $this->datos(['name' => '  Ana   Pérez ', 'email' => '  ANA@Correo.TEST ', 'password' => 'corta']))
            ->assertRedirect('/registro')->assertSessionHasErrors('password')
            ->assertSessionHasInput('email', 'ANA@Correo.TEST');

        $this->post('/registro', $this->datos(['name' => '  Ana   Pérez ', 'email' => '  ANA@Correo.TEST ']))->assertRedirect(route('verification.notice'));
        $usuario = User::where('email', 'ana@correo.test')->firstOrFail();
        $this->assertSame('Ana Pérez', $usuario->name);
        Storage::disk('local')->assertExists($usuario->foto);

        $this->post('/logout');
        $this->post('/registro', $this->datos(['email' => 'ANA@correo.test']))->assertSessionHasErrors(['email' => 'Ya existe una cuenta con ese correo.']);
    }

    public function test_login_exige_correo_y_contrasena_y_no_distingue_mayusculas_del_correo(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email' => 'Escriba su correo electrónico.', 'password' => 'Escriba su contraseña.']);
        $this->post('/login', ['email' => 'no-es-correo', 'password' => 'x'])->assertSessionHasErrors(['email' => 'Escriba un correo válido, por ejemplo nombre@correo.com.']);

        $usuario = User::where('rol', User::ADMIN)->firstOrFail();
        $this->post('/login', ['email' => '  '.strtoupper($usuario->email).' ', 'password' => 'Admin123*'])->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($usuario);
    }
}
