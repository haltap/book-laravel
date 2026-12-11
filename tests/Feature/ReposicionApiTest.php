<?php

namespace Tests\Feature;

use App\Mail\LibroDisponibleMail;
use App\Models\Catalogos\EstadoNotificacion;
use App\Models\Catalogos\EstadoReposicion;
use App\Models\Catalogos\TipoSeguimiento;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\Proveedor;
use App\Models\ReposicionInventario;
use App\Models\SeguimientoLibro;
use App\Models\User;
use Database\Seeders\ReposicionesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReposicionApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Sanctum::actingAs(User::firstOrFail());
    }

    private function libro(string $titulo): Libro
    {
        return Libro::where('titulo', $titulo)->firstOrFail();
    }

    private function datos(array $cambios = []): array
    {
        return [
            'proveedorId' => Proveedor::orderBy('proveedorId')->firstOrFail()->proveedorId,
            'libroId' => $this->libro('El vampiro')->libroId,
            'cantidadRecibida' => 12,
            'costoUnitario' => 150.5,
            'numeroDocumentoProveedor' => 'FP-PRUEBA-1',
            'fechaRecepcion' => now()->toDateString(),
            ...$cambios,
        ];
    }

    private function seguimiento(Libro $libro, Cliente $cliente, string $tipo): SeguimientoLibro
    {
        $this->actingAs(User::firstOrFail());
        $seguimiento = new SeguimientoLibro([
            'clienteId' => $cliente->clienteId,
            'libroId' => $libro->libroId,
            'tipoSeguimientoId' => TipoSeguimiento::idDe($tipo),
            'estadoNotificacionId' => EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE),
            'fechaRegistro' => now(),
        ]);
        $seguimiento->codigoSolicitud = 'SOL-T'.$cliente->clienteId.'-'.$tipo;
        $seguimiento->save();

        return $seguimiento;
    }

    public function test_requiere_token(): void
    {
        $this->app['auth']->forgetGuards();
        $this->withHeaders(['Authorization' => ''])->getJson('/api/reposiciones')->assertUnauthorized();
    }

    public function test_lista_con_busqueda_filtros_y_paginacion(): void
    {
        $this->getJson('/api/reposiciones?per_page=10')->assertOk()
            ->assertJsonPath('meta.total', ReposicionInventario::count())->assertJsonCount(10, 'data');

        $borradores = ReposicionInventario::whereHas('estado', fn ($q) => $q->where('codigo', EstadoReposicion::BORRADOR))->count();
        $this->getJson('/api/reposiciones?estado=BORRADOR')->assertOk()->assertJsonPath('meta.total', $borradores);

        $this->getJson('/api/reposiciones?q='.urlencode(ReposicionesSeeder::LIBRO_EN_BORRADOR))
            ->assertOk()->assertJsonPath('data.0.libro.titulo', ReposicionesSeeder::LIBRO_EN_BORRADOR);

        $proveedor = Proveedor::orderBy('proveedorId')->firstOrFail();
        $respuesta = $this->getJson("/api/reposiciones?proveedor={$proveedor->proveedorId}&per_page=50")->assertOk();
        $this->assertSame([$proveedor->proveedorId], collect($respuesta->json('data'))->pluck('proveedor.proveedorId')->unique()->values()->all());

        $this->getJson('/api/reposiciones?estado=PERDIDA&fecha_desde=2026-12-01&fecha_hasta=2026-01-01')
            ->assertUnprocessable()->assertJsonValidationErrors(['estado', 'fecha_hasta']);
    }

    public function test_crea_borrador_con_costo_total_sin_tocar_existencias(): void
    {
        $libro = $this->libro('El vampiro');

        $siguiente = ReposicionInventario::count() + 1;
        $this->postJson('/api/reposiciones', $this->datos())
            ->assertCreated()
            ->assertJsonPath('data.numeroEntrada', 'REP-'.str_pad((string) $siguiente, 8, '0', STR_PAD_LEFT))
            ->assertJsonPath('data.estado.codigo', EstadoReposicion::BORRADOR)
            ->assertJsonPath('data.costoTotal', '1806.00');

        $this->assertSame($libro->existenciasFisicas, $libro->fresh()->existenciasFisicas);
    }

    public function test_validaciones(): void
    {
        $this->postJson('/api/reposiciones', [])->assertUnprocessable()
            ->assertJsonValidationErrors(['proveedorId', 'libroId', 'cantidadRecibida', 'costoUnitario', 'numeroDocumentoProveedor', 'fechaRecepcion']);

        $this->postJson('/api/reposiciones', $this->datos(['libroId' => $this->libro('Bases de datos con MySQL')->libroId]))
            ->assertUnprocessable()->assertJsonValidationErrors(['libroId']);

        $this->postJson('/api/reposiciones', $this->datos(['cantidadRecibida' => 0, 'fechaRecepcion' => now()->addDays(3)->toDateString()]))
            ->assertUnprocessable()->assertJsonValidationErrors(['cantidadRecibida', 'fechaRecepcion']);

        $this->postJson('/api/reposiciones', $this->datos())->assertCreated();
        $this->postJson('/api/reposiciones', $this->datos())
            ->assertUnprocessable()->assertJsonValidationErrors(['numeroDocumentoProveedor']);
    }

    public function test_confirmar_suma_existencias_y_avisa_solo_a_la_lista_de_espera(): void
    {
        Mail::fake();
        $libro = $this->libro(ReposicionesSeeder::LIBRO_EN_BORRADOR);
        $enEspera = SeguimientoLibro::where('libroId', $libro->libroId)
            ->where('tipoSeguimientoId', TipoSeguimiento::idDe(TipoSeguimiento::EN_ESPERA))
            ->where('estadoNotificacionId', EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE))->get();
        $this->assertGreaterThan(0, $enEspera->count());
        $favorito = $this->seguimiento($libro, Cliente::whereNotIn('clienteId', $enEspera->pluck('clienteId'))->firstOrFail(), TipoSeguimiento::FAVORITO);
        $entrada = ReposicionInventario::where('libroId', $libro->libroId)->firstOrFail();

        $this->postJson("/api/reposiciones/{$entrada->reposicionInventarioId}/confirmar")
            ->assertOk()
            ->assertJsonPath('data.estado.codigo', EstadoReposicion::CONFIRMADA)
            ->assertJsonPath('data.libro.existenciasFisicas', 10)
            ->assertJsonPath('data.clientesAvisados', $enEspera->count());

        foreach ($enEspera as $espera) {
            $this->assertSame(EstadoNotificacion::idDe(EstadoNotificacion::NOTIFICADO), $espera->fresh()->estadoNotificacionId);
            $this->assertNotNull($espera->fresh()->fechaEnvioCorreo);
            Mail::assertSent(LibroDisponibleMail::class, fn ($correo) => $correo->hasTo($espera->cliente->correo));
        }
        $this->assertSame(EstadoNotificacion::idDe(EstadoNotificacion::PENDIENTE), $favorito->fresh()->estadoNotificacionId);
        Mail::assertSentCount($enEspera->count());

        $this->postJson("/api/reposiciones/{$entrada->reposicionInventarioId}/confirmar")
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
        $this->putJson("/api/reposiciones/{$entrada->reposicionInventarioId}", $this->datos())
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }

    public function test_anular_confirmada_resta_existencias_si_alcanzan(): void
    {
        $libro = $this->libro('El vampiro');
        $antes = $libro->existenciasFisicas;
        $id = $this->postJson('/api/reposiciones', $this->datos())->json('data.reposicionInventarioId');
        $this->postJson("/api/reposiciones/{$id}/confirmar")->assertOk();
        $this->assertSame($antes + 12, $libro->fresh()->existenciasFisicas);

        $this->postJson("/api/reposiciones/{$id}/anular")->assertOk()->assertJsonPath('data.estado.codigo', EstadoReposicion::ANULADA);
        $this->assertSame($antes, $libro->fresh()->existenciasFisicas);

        // Si ya se vendieron los ejemplares, no se puede anular.
        $otra = $this->postJson('/api/reposiciones', $this->datos(['numeroDocumentoProveedor' => 'FP-PRUEBA-2']))->json('data.reposicionInventarioId');
        $this->postJson("/api/reposiciones/{$otra}/confirmar")->assertOk();
        Libro::whereKey($libro->libroId)->update(['existenciasFisicas' => 3]);
        $this->postJson("/api/reposiciones/{$otra}/anular")->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }

    public function test_actualiza_muestra_y_elimina(): void
    {
        $id = $this->postJson('/api/reposiciones', $this->datos())->json('data.reposicionInventarioId');

        $this->putJson("/api/reposiciones/{$id}", $this->datos(['cantidadRecibida' => 20]))
            ->assertOk()->assertJsonPath('data.cantidadRecibida', 20)->assertJsonPath('data.costoTotal', '3010.00');
        $this->getJson("/api/reposiciones/{$id}")->assertOk()->assertJsonPath('data.libro.titulo', 'El vampiro');

        $this->deleteJson("/api/reposiciones/{$id}")->assertNoContent();
        $this->getJson("/api/reposiciones/{$id}")->assertNotFound();
        $this->assertSoftDeleted('reposicionesInventario', ['reposicionInventarioId' => $id], deletedAtColumn: 'fechaEliminacion');

        $confirmada = ReposicionInventario::whereHas('estado', fn ($q) => $q->where('codigo', EstadoReposicion::CONFIRMADA))->firstOrFail();
        $this->deleteJson("/api/reposiciones/{$confirmada->reposicionInventarioId}")->assertUnprocessable();
    }
}
