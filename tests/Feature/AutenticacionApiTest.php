<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class AutenticacionApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_valido_devuelve_token_de_dos_horas(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $respuesta = $this->postJson('/api/login', [
            'email' => $usuario->email,
            'password' => 'secreto123',
        ]);

        $respuesta->assertOk()
            ->assertJsonStructure(['token', 'token_type', 'expires_at', 'user' => ['id', 'name', 'email']])
            ->assertJsonMissingPath('user.password');

        $token = PersonalAccessToken::firstOrFail();
        $this->assertTrue($token->expires_at->between(now()->addMinutes(119), now()->addMinutes(121)));
    }

    public function test_login_invalido_devuelve_error_generico(): void
    {
        $usuario = User::factory()->create(['password' => 'secreto123']);

        $this->postJson('/api/login', ['email' => $usuario->email, 'password' => 'incorrecta'])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Credenciales incorrectas.']);

        $this->postJson('/api/login', ['email' => 'nadie@book.test', 'password' => 'incorrecta'])
            ->assertUnauthorized()
            ->assertExactJson(['message' => 'Credenciales incorrectas.']);

        $this->assertSame(0, PersonalAccessToken::count());
    }

    public function test_login_valida_campos_con_422(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_login_limita_a_seis_intentos_por_minuto(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/login', ['email' => 'nadie@book.test', 'password' => 'x'])->assertUnauthorized();
        }

        $this->postJson('/api/login', ['email' => 'nadie@book.test', 'password' => 'x'])->assertStatus(429);
    }

    public function test_me_sin_token_devuelve_401(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_me_con_token_valido_devuelve_el_usuario(): void
    {
        $usuario = User::factory()->create();
        $token = $usuario->createToken('api', ['*'], now()->addHours(2))->plainTextToken;

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.id', $usuario->id)
            ->assertJsonMissingPath('user.password');
    }

    public function test_token_vencido_devuelve_401(): void
    {
        $usuario = User::factory()->create();
        $token = $usuario->createToken('api', ['*'], now()->subMinute())->plainTextToken;

        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_logout_revoca_solo_el_token_actual(): void
    {
        $usuario = User::factory()->create();
        $tokenUsado = $usuario->createToken('api', ['*'], now()->addHours(2))->plainTextToken;
        $otroToken = $usuario->createToken('otro', ['*'], now()->addHours(2))->plainTextToken;

        $this->withToken($tokenUsado)->postJson('/api/logout')->assertOk();

        $this->assertNull(PersonalAccessToken::findToken($tokenUsado));
        $this->assertNotNull(PersonalAccessToken::findToken($otroToken));

        // Olvidar el usuario resuelto en la petición anterior para probar el token revocado.
        $this->app['auth']->forgetGuards();
        $this->withToken($tokenUsado)->getJson('/api/me')->assertUnauthorized();
    }
}
