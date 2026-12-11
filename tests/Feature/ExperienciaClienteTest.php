<?php

namespace Tests\Feature;

use App\Mail\RestablecerContrasenaMail;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExperienciaClienteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
    }

    private function cliente(): User
    {
        return User::where('email', 'cliente@book.test')->firstOrFail();
    }

    public function test_recuperar_la_contrasena_por_correo(): void
    {
        $this->get('/login')->assertSee('¿Olvidó su contraseña?');
        $this->get('/olvide-contrasena')->assertOk();

        $this->post('/olvide-contrasena', ['email' => 'nadie@correo.test'])->assertSessionHas('status');
        Mail::assertNothingSent();

        $this->post('/olvide-contrasena', ['email' => 'cliente@book.test'])->assertSessionHas('status');
        $enlace = null;
        Mail::assertSent(RestablecerContrasenaMail::class, function (RestablecerContrasenaMail $correo) use (&$enlace) {
            $enlace = $correo->enlace;

            return $correo->hasTo('cliente@book.test') && str_contains($correo->render(), 'contraseña nueva');
        });
        $this->get($enlace)->assertOk();
        $token = basename(parse_url($enlace, PHP_URL_PATH));
        $datos = ['token' => $token, 'email' => 'cliente@book.test', 'password' => 'Nueva2026ab', 'password_confirmation' => 'Nueva2026ab'];

        $this->post('/restablecer-contrasena', $datos)->assertRedirect('/login');
        $this->assertTrue(Hash::check('Nueva2026ab', $this->cliente()->password));
        $this->post('/restablecer-contrasena', $datos)->assertSessionHasErrors('email');
    }

    public function test_lo_que_quiso_el_visitante_se_completa_al_entrar(): void
    {
        $libro = Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))->where('existenciasFisicas', '>', 0)->firstOrFail();
        $login = ['email' => 'cliente@book.test', 'password' => 'Cliente123*'];

        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])->assertRedirect('/login');
        $this->post('/login', $login)->assertRedirect(route('tienda.show', $libro->libroId))->assertSessionHas('status');
        $this->assertSame(["{$libro->libroId}-FISICA" => 1], session('carrito'));

        $this->post('/logout')->assertRedirect(route('tienda.index'));
        $this->post('/guardados', ['libroId' => $libro->libroId, 'tipo' => 'FAVORITO'])->assertRedirect('/login');
        $this->post('/login', $login)->assertRedirect(route('tienda.show', $libro->libroId));
        $this->assertSame(1, SeguimientoLibro::where('clienteId', $this->cliente()->clienteId)->count());
    }

    public function test_mi_cuenta_guarda_datos_y_cambia_la_contrasena(): void
    {
        $this->actingAs($this->cliente())->get('/mi-cuenta')->assertOk();

        $this->put('/mi-cuenta', [
            'name' => 'Nombre Nuevo', 'telefono' => '9999-0000', 'direccionEnvio' => 'Centro',
            'foto' => UploadedFile::fake()->image('yo.png'), 'rol' => 'ADMIN', 'email' => 'otro@correo.test',
        ])->assertSessionHasNoErrors();
        $usuario = $this->cliente(); // el correo y el rol no cambiaron
        $this->assertSame(User::CLIENTE, $usuario->rol);
        $this->assertSame('Nombre Nuevo', $usuario->cliente->nombreCompleto);
        Storage::disk('local')->assertExists($usuario->foto);

        $nueva = ['password' => 'Otra2026abc', 'password_confirmation' => 'Otra2026abc'];
        $this->put('/mi-cuenta/contrasena', ['actual' => 'mala'] + $nueva)->assertSessionHasErrors('actual');
        $this->put('/mi-cuenta/contrasena', ['actual' => 'Cliente123*'] + $nueva)->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('Otra2026abc', $this->cliente()->password));
    }

    public function test_las_pantallas_de_error_tienen_salida(): void
    {
        $this->get('/no-existe')->assertNotFound()->assertSee('Ir al catálogo');
        $this->actingAs($this->cliente())->get('/inicio')->assertForbidden()->assertSee('Ir al catálogo');
    }
}
