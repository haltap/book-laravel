<?php

namespace Tests\Feature;

use App\Mail\ConfirmarCuentaMail;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TiendaTest extends TestCase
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

    private function libroFisico(): Libro
    {
        return Libro::whereHas('formato', fn ($q) => $q->where('permiteFisico', true))
            ->where('existenciasFisicas', '>=', 2)->orderBy('libroId')->firstOrFail();
    }

    private function datosRegistro(array $cambios = []): array
    {
        return array_merge([
            'name' => 'Ana Nueva',
            'email' => 'ana@correo.test',
            'password' => 'Lectura2026',
            'password_confirmation' => 'Lectura2026',
            'foto' => UploadedFile::fake()->image('yo.png', 200, 200),
        ], $cambios);
    }

    public function test_el_catalogo_y_el_detalle_se_ven_sin_sesion(): void
    {
        $libro = $this->libroFisico();

        $this->get('/')->assertOk()->assertSee('Registrarse')->assertDontSee('Facturación');
        $this->get('/?q='.urlencode($libro->titulo))->assertOk()->assertSee($libro->titulo);
        $this->get('/?q=zzzzzz')->assertOk()->assertSee('No hay libros que cumplan');
        $this->get("/tienda/{$libro->libroId}")->assertOk()->assertSee($libro->titulo)->assertSee('Agregar libro físico');
        $this->get('/tienda/999999')->assertNotFound();
    }

    public function test_agregar_sin_sesion_pide_login_y_regresa_al_libro(): void
    {
        $libro = $this->libroFisico();
        $pagina = url("/tienda/{$libro->libroId}");

        $this->from($pagina)->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])
            ->assertRedirect('/login');
        $this->get('/carrito')->assertRedirect('/login');

        $this->from($pagina)->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA']);
        $this->post('/login', ['email' => 'cliente@book.test', 'password' => 'Cliente123*'])->assertRedirect($pagina);
    }

    public function test_un_cliente_no_entra_a_la_administracion_ni_a_la_api(): void
    {
        $cliente = User::factory()->cliente()->create(['password' => 'secreto123']);

        foreach (['/inicio', '/ordenes', '/ordenes/create', '/facturas', '/reposiciones', '/licencias', '/seguimientos'] as $ruta) {
            $this->actingAs($cliente)->get($ruta)->assertForbidden();
        }
        $this->postJson('/api/login', ['email' => $cliente->email, 'password' => 'secreto123'])->assertForbidden();

        Sanctum::actingAs($cliente);
        foreach (['/api/ordenes', '/api/facturas', '/api/reposiciones', '/api/licencias', '/api/seguimientos'] as $ruta) {
            $this->getJson($ruta)->assertForbidden();
        }
    }

    public function test_el_login_de_cliente_no_lo_devuelve_a_una_pantalla_del_personal(): void
    {
        $this->get('/ordenes')->assertRedirect('/login');

        $this->post('/login', ['email' => 'cliente@book.test', 'password' => 'Cliente123*'])
            ->assertRedirect(route('tienda.index'));
    }

    public function test_registro_crea_cliente_sin_privilegios_y_envia_confirmacion_sin_contrasena(): void
    {
        $this->post('/registro', $this->datosRegistro(['rol' => 'ADMIN', 'clienteId' => 1]))
            ->assertRedirect(route('verification.notice'));

        $usuario = User::where('email', 'ana@correo.test')->firstOrFail();
        $this->assertSame(User::CLIENTE, $usuario->rol);
        $this->assertNull($usuario->clienteId);
        $this->assertNull($usuario->email_verified_at);
        Storage::disk('local')->assertExists($usuario->foto);
        $this->assertAuthenticatedAs($usuario);
        $this->assertSame(0, Cliente::where('correo', 'ana@correo.test')->count());

        Mail::assertSent(ConfirmarCuentaMail::class, function (ConfirmarCuentaMail $correo) {
            $html = $correo->render();

            return $correo->hasTo('ana@correo.test')
                && str_contains($html, 'ana@correo.test')
                && ! str_contains($html, 'Lectura2026');
        });
        $this->get('/perfil/foto')->assertOk();
    }

    public function test_registro_valida_correo_contrasena_e_imagen(): void
    {
        $this->post('/registro', $this->datosRegistro([
            'email' => 'cliente@book.test',
            'password' => 'corta',
            'password_confirmation' => 'otra',
            'foto' => UploadedFile::fake()->create('virus.php', 10, 'text/x-php'),
        ]))->assertSessionHasErrors(['email', 'password', 'foto']);

        $this->assertGuest();
    }

    public function test_sin_confirmar_no_compra_y_al_confirmar_se_crea_la_ficha(): void
    {
        $this->post('/registro', $this->datosRegistro());
        $libro = $this->libroFisico();
        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])
            ->assertRedirect(route('verification.notice'));

        $enlace = null;
        Mail::assertSent(ConfirmarCuentaMail::class, function (ConfirmarCuentaMail $correo) use (&$enlace) {
            $enlace = $correo->enlace;

            return true;
        });
        $this->get($enlace.'x')->assertForbidden();
        $this->get($enlace)->assertRedirect();

        $usuario = User::where('email', 'ana@correo.test')->firstOrFail();
        $this->assertNotNull($usuario->email_verified_at);
        $this->assertSame('ana@correo.test', $usuario->cliente->correo);
    }

    public function test_el_enlace_confirma_inicia_sesion_y_no_sirve_dos_veces(): void
    {
        $this->post('/registro', $this->datosRegistro());
        $enlace = null;
        Mail::assertSent(ConfirmarCuentaMail::class, function (ConfirmarCuentaMail $correo) use (&$enlace) {
            $enlace = $correo->enlace;

            return true;
        });
        $usuario = User::where('email', 'ana@correo.test')->firstOrFail();

        // Se abre en un navegador donde está la sesión de otra persona.
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail())
            ->get($enlace)->assertRedirect(route('tienda.index'))->assertSessionHas('status');
        $this->assertAuthenticatedAs($usuario);
        $this->assertNotNull($usuario->fresh()->email_verified_at);

        $this->post('/logout');
        $this->get($enlace)->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_sus_secciones_aparecen_en_el_menu_solo_con_el_correo_confirmado(): void
    {
        $enlaces = ['href="'.route('estanteria.biblioteca').'"', 'href="'.route('pedidos.index').'"', 'href="'.route('estanteria.index').'" '];
        $usuario = User::factory()->cliente()->unverified()->create();

        $pagina = $this->actingAs($usuario)->get('/')->assertOk()->assertSee('Catálogo');
        foreach ($enlaces as $enlace) {
            $pagina->assertDontSee($enlace, false);
        }

        $usuario->markEmailAsVerified();
        $pagina = $this->actingAs($usuario->fresh())->get('/')->assertOk();
        foreach ($enlaces as $enlace) {
            $pagina->assertSee($enlace, false);
        }
    }

    public function test_la_imagen_se_conserva_cuando_falla_otro_dato_del_registro(): void
    {
        // Se sigue la redirección para ver el formulario tal como vuelve.
        $this->followingRedirects()->from('/registro')
            ->post('/registro', $this->datosRegistro(['password_confirmation' => 'otra']))
            ->assertSee('name="fotoGuardada"', false);
        $this->followRedirects = false;
        $temporal = session('registro.foto');
        Storage::disk('local')->assertExists($temporal);

        $this->get('/registro/foto')->assertOk();

        $datos = $this->datosRegistro(['fotoGuardada' => '1']);
        unset($datos['foto']);
        $this->post('/registro', $datos)->assertRedirect(route('verification.notice'));

        $usuario = User::where('email', 'ana@correo.test')->firstOrFail();
        Storage::disk('local')->assertExists($usuario->foto);
        Storage::disk('local')->assertMissing($temporal);
    }

    public function test_confirmar_enlaza_la_ficha_que_ya_tenia_el_cliente(): void
    {
        $existente = Cliente::orderBy('clienteId')->firstOrFail();
        $usuario = User::factory()->cliente()->create(['email' => $existente->correo]);

        $this->actingAs($usuario)->get('/mis-pedidos')->assertOk();

        $this->assertSame($existente->clienteId, $usuario->fresh()->clienteId);
        $this->assertSame(1, Cliente::where('correo', $existente->correo)->count());
    }

    public function test_cliente_confirmado_hace_un_pedido_pendiente_con_el_precio_del_libro(): void
    {
        $usuario = User::where('email', 'cliente@book.test')->firstOrFail();
        $libro = $this->libroFisico();
        $existencias = $libro->existenciasFisicas;

        $this->actingAs($usuario)
            ->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA', 'cantidad' => 2, 'precioUnitario' => 1])
            ->assertRedirect("/tienda/{$libro->libroId}");
        $this->get('/carrito')->assertOk()->assertSee($libro->titulo);
        $this->post('/carrito/pedido', [])->assertSessionHasErrors('direccionEnvio');
        $this->post('/carrito/pedido', ['direccionEnvio' => 'Barrio El Centro, Choluteca'])->assertRedirect(route('pago.show', OrdenVenta::max('ordenVentaId')));

        $orden = OrdenVenta::with('estado')->where('clienteId', $usuario->clienteId)->firstOrFail();
        $this->assertSame('PENDIENTE', $orden->estado->codigo);
        $this->assertEquals(round(2 * (float) $libro->precioVenta, 2), (float) $orden->montoTotal);
        $this->assertSame($existencias, $libro->fresh()->existenciasFisicas);
        $this->get('/mis-pedidos')->assertOk()->assertSee($orden->numeroOrden);
        $this->post('/carrito/pedido', ['direccionEnvio' => 'x'])->assertSessionHasErrors('carrito');
    }

    public function test_no_se_agrega_mas_de_lo_que_hay_y_el_personal_no_usa_carrito(): void
    {
        $libro = $this->libroFisico();
        $libro->existenciasFisicas = 1;
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $libro->save();

        $this->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA'])->assertForbidden();
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail())
            ->post('/carrito', ['libroId' => $libro->libroId, 'modalidad' => 'FISICA', 'cantidad' => 2])
            ->assertSessionHasErrors('carrito');
    }
}
