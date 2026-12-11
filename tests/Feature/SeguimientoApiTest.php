<?php

namespace Tests\Feature;

use App\Mail\LibroDisponibleMail;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Database\Seeders\ReposicionesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SeguimientoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed();
        Mail::fake(); // después del seeder, que ya envía avisos
        Sanctum::actingAs(User::firstOrFail());
    }

    private function libro(string $titulo): Libro
    {
        return Libro::where('titulo', $titulo)->firstOrFail();
    }

    /** Cliente sin ningún seguimiento del libro. */
    private function clienteLibre(Libro $libro): Cliente
    {
        return Cliente::whereDoesntHave('seguimientos', fn ($q) => $q->withTrashed()->where('libroId', $libro->libroId))
            ->orderBy('clienteId')->firstOrFail();
    }

    public function test_requiere_token(): void
    {
        $this->app['auth']->forgetGuards();
        $this->withHeaders(['Authorization' => ''])->getJson('/api/seguimientos')->assertUnauthorized();
    }

    public function test_lista_con_busqueda_filtros_y_paginacion(): void
    {
        $total = SeguimientoLibro::count();
        $this->getJson('/api/seguimientos?per_page=10&page=2')->assertOk()
            ->assertJsonPath('meta.total', $total)->assertJsonPath('meta.current_page', 2)->assertJsonCount(10, 'data');

        $espera = SeguimientoLibro::where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))->count();
        $respuesta = $this->getJson('/api/seguimientos?tipo=EN_ESPERA&per_page=50')->assertOk()->assertJsonPath('meta.total', $espera);
        $this->assertSame(['EN_ESPERA'], collect($respuesta->json('data'))->pluck('tipo.codigo')->unique()->values()->all());

        $this->getJson('/api/seguimientos?tipo=EN_ESPERA&estado=NOTIFICADO')->assertOk()->assertJsonPath('meta.total', 3);
        $this->getJson('/api/seguimientos?q='.urlencode(ReposicionesSeeder::LIBRO_EN_BORRADOR).'&per_page=50')
            ->assertOk()->assertJsonPath('data.0.libro.titulo', ReposicionesSeeder::LIBRO_EN_BORRADOR);

        $this->getJson('/api/seguimientos?tipo=DESEO&fecha_desde=2026-12-01&fecha_hasta=2026-01-01')
            ->assertUnprocessable()->assertJsonValidationErrors(['tipo', 'fecha_hasta']);
    }

    public function test_crea_favorito_y_lista_de_espera_solo_de_agotados(): void
    {
        $agotado = $this->libro(ReposicionesSeeder::LIBRO_EN_BORRADOR);
        $cliente = $this->clienteLibre($agotado);

        $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $agotado->libroId, 'tipo' => 'EN_ESPERA'])
            ->assertCreated()
            ->assertJsonPath('data.codigoSolicitud', 'SOL-'.str_pad((string) SeguimientoLibro::count(), 8, '0', STR_PAD_LEFT))
            ->assertJsonPath('data.estadoNotificacion.codigo', EstadoNotificacion::PENDIENTE);

        // Repetida, con existencias o solo digital: 422.
        $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $agotado->libroId, 'tipo' => 'EN_ESPERA'])
            ->assertUnprocessable()->assertJsonValidationErrors(['libroId']);
        $conExistencias = $this->libro('El vampiro');
        $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $conExistencias->libroId, 'tipo' => 'EN_ESPERA'])
            ->assertUnprocessable()->assertJsonValidationErrors(['tipo']);
        $digital = $this->libro('Bases de datos con MySQL');
        $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $digital->libroId, 'tipo' => 'EN_ESPERA'])
            ->assertUnprocessable()->assertJsonValidationErrors(['tipo']);

        // Favorito admite cualquier libro.
        $this->postJson('/api/seguimientos', ['clienteId' => $this->clienteLibre($digital)->clienteId, 'libroId' => $digital->libroId, 'tipo' => 'FAVORITO'])
            ->assertCreated()->assertJsonPath('data.tipo.codigo', TipoSeguimiento::FAVORITO);

        $this->postJson('/api/seguimientos', [])->assertUnprocessable()->assertJsonValidationErrors(['clienteId', 'libroId', 'tipo']);
    }

    public function test_cambiar_tipo_avisar_y_eliminar(): void
    {
        $agotado = $this->libro(ReposicionesSeeder::LIBRO_EN_BORRADOR);
        $id = $this->postJson('/api/seguimientos', ['clienteId' => $this->clienteLibre($agotado)->clienteId, 'libroId' => $agotado->libroId, 'tipo' => 'FAVORITO'])
            ->json('data.seguimientoLibroId');

        $this->putJson("/api/seguimientos/{$id}", ['tipo' => 'EN_ESPERA'])->assertOk()->assertJsonPath('data.tipo.codigo', TipoSeguimiento::EN_ESPERA);

        // Agotado: todavía no se puede avisar.
        $this->postJson("/api/seguimientos/{$id}/avisar")->assertUnprocessable()->assertJsonValidationErrors(['estado']);
        Libro::whereKey($agotado->libroId)->update(['existenciasFisicas' => 3]);
        $this->postJson("/api/seguimientos/{$id}/avisar")->assertOk()->assertJsonPath('data.estadoNotificacion.codigo', EstadoNotificacion::NOTIFICADO);
        Mail::assertSent(LibroDisponibleMail::class, 1);
        $this->postJson("/api/seguimientos/{$id}/avisar")->assertUnprocessable();

        $this->getJson("/api/seguimientos/{$id}")->assertOk();
        $this->deleteJson("/api/seguimientos/{$id}")->assertNoContent();
        $this->getJson("/api/seguimientos/{$id}")->assertNotFound();
        $this->assertSoftDeleted('seguimientosLibro', ['seguimientoLibroId' => $id], deletedAtColumn: 'fechaEliminacion');
    }

    public function test_volver_a_agregar_restaura_la_misma_solicitud(): void
    {
        $libro = $this->libro('El vampiro');
        $cliente = $this->clienteLibre($libro);
        $creada = $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $libro->libroId, 'tipo' => 'FAVORITO'])->json('data');
        $this->deleteJson("/api/seguimientos/{$creada['seguimientoLibroId']}")->assertNoContent();

        $this->postJson('/api/seguimientos', ['clienteId' => $cliente->clienteId, 'libroId' => $libro->libroId, 'tipo' => 'FAVORITO'])
            ->assertCreated()->assertJsonPath('data.codigoSolicitud', $creada['codigoSolicitud']);
    }
}
