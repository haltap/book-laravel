<?php

namespace Tests\Feature;

use App\Models\Catalogos\EstadoOrden;
use App\Models\Catalogos\ModalidadLibro;
use App\Models\Cliente;
use App\Models\Libro;
use App\Models\OrdenVenta;
use App\Models\User;
use Database\Seeders\OrdenesVentaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class OrdenVentaApiTest extends TestCase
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

    private function cuerpo(array $lineas, ?int $clienteId = null): array
    {
        return [
            'clienteId' => $clienteId ?? Cliente::orderBy('clienteId')->firstOrFail()->clienteId,
            'detalles' => $lineas,
        ];
    }

    private function linea(string $titulo, string $modalidad, int $cantidad = 1): array
    {
        return [
            'libroId' => $this->libro($titulo)->libroId,
            'modalidadLibroId' => ModalidadLibro::idDe($modalidad),
            'cantidad' => $cantidad,
        ];
    }

    public function test_requiere_token(): void
    {
        $this->app['auth']->forgetGuards();
        $this->withHeaders(['Authorization' => ''])->getJson('/api/ordenes')->assertUnauthorized();
    }

    public function test_lista_paginada_con_busqueda_y_filtros(): void
    {
        $this->getJson('/api/ordenes?per_page=10')
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.total', OrdenesVentaSeeder::TOTAL)
            ->assertJsonPath('meta.per_page', 10);

        $pendientes = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', EstadoOrden::PENDIENTE))->count();
        $respuesta = $this->getJson('/api/ordenes?estado=PENDIENTE&per_page=50')->assertOk();
        $this->assertSame($pendientes, $respuesta->json('meta.total'));
        $this->assertSame(['PENDIENTE'], collect($respuesta->json('data'))->pluck('estado.codigo')->unique()->values()->all());

        $numero = OrdenVenta::orderBy('ordenVentaId')->first()->numeroOrden;
        $this->getJson('/api/ordenes?q='.$numero)
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.numeroOrden', $numero);

        $this->getJson('/api/ordenes?q=zzzz-no-existe')->assertOk()->assertJsonPath('meta.total', 0);
        $this->getJson('/api/ordenes?per_page=7&estado=INVENTADO')->assertUnprocessable()
            ->assertJsonValidationErrors(['per_page', 'estado']);
    }

    public function test_crea_orden_con_numero_correlativo_y_total(): void
    {
        $respuesta = $this->postJson('/api/ordenes', $this->cuerpo([
            $this->linea('Prisión verde', ModalidadLibro::FISICA, 2),
            $this->linea('Bases de datos con MySQL', ModalidadLibro::DIGITAL),
        ]));

        $respuesta->assertCreated()
            ->assertJsonPath('data.numeroOrden', 'ORD-'.str_pad((string) (OrdenesVentaSeeder::TOTAL + 1), 8, '0', STR_PAD_LEFT))
            ->assertJsonPath('data.estado.codigo', EstadoOrden::PENDIENTE)
            ->assertJsonPath('data.montoTotal', '1220.00') // 2 × 350 + 520
            ->assertJsonCount(2, 'data.detalles')
            ->assertJsonMissingPath('data.creadoPor');
    }

    public function test_valida_reglas_de_negocio_al_crear(): void
    {
        $this->postJson('/api/ordenes', ['detalles' => []])
            ->assertUnprocessable()->assertJsonValidationErrors(['clienteId', 'detalles']);

        // Libro solo digital pedido en modalidad física.
        $this->postJson('/api/ordenes', $this->cuerpo([$this->linea('Bases de datos con MySQL', ModalidadLibro::FISICA)]))
            ->assertUnprocessable()->assertJsonValidationErrors(['detalles.0.modalidadLibroId']);

        // Digital con cantidad distinta de 1.
        $this->postJson('/api/ordenes', $this->cuerpo([$this->linea('Bases de datos con MySQL', ModalidadLibro::DIGITAL, 3)]))
            ->assertUnprocessable()->assertJsonValidationErrors(['detalles.0.cantidad']);

        // Línea repetida.
        $linea = $this->linea('Prisión verde', ModalidadLibro::FISICA);
        $this->postJson('/api/ordenes', $this->cuerpo([$linea, $linea]))
            ->assertUnprocessable()->assertJsonValidationErrors(['detalles.1.libroId']);
    }

    public function test_confirmar_descuenta_y_cancelar_devuelve_existencias(): void
    {
        $libro = $this->libro('El jaguar que no rugía');
        $antes = $libro->existenciasFisicas;
        $id = $this->postJson('/api/ordenes', $this->cuerpo([$this->linea('El jaguar que no rugía', ModalidadLibro::FISICA, 3)]))
            ->json('data.ordenVentaId');

        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::CONFIRMADA])
            ->assertOk()->assertJsonPath('data.estado.codigo', EstadoOrden::CONFIRMADA);
        $this->assertSame($antes - 3, $libro->fresh()->existenciasFisicas);

        // Una orden confirmada ya no se edita.
        $this->putJson("/api/ordenes/{$id}", $this->cuerpo([$this->linea('Prisión verde', ModalidadLibro::FISICA)]))
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);

        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::CANCELADA])->assertOk();
        $this->assertSame($antes, $libro->fresh()->existenciasFisicas);
    }

    public function test_no_confirma_sin_existencias(): void
    {
        $libro = $this->libro('Redes para principiantes');
        $id = $this->postJson('/api/ordenes', $this->cuerpo([
            $this->linea('Redes para principiantes', ModalidadLibro::FISICA, $libro->existenciasFisicas + 1),
        ]))->json('data.ordenVentaId');

        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::CONFIRMADA])
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
        $this->assertSame($libro->existenciasFisicas, $libro->fresh()->existenciasFisicas);
    }

    public function test_transiciones_invalidas(): void
    {
        $id = $this->postJson('/api/ordenes', $this->cuerpo([$this->linea('Prisión verde', ModalidadLibro::FISICA)]))
            ->json('data.ordenVentaId');

        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::ENTREGADA])->assertUnprocessable();
        $this->patchJson("/api/ordenes/{$id}/estado", ['estado' => EstadoOrden::FACTURADA])
            ->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }

    public function test_actualiza_muestra_y_elimina(): void
    {
        $id = $this->postJson('/api/ordenes', $this->cuerpo([$this->linea('Prisión verde', ModalidadLibro::FISICA)]))
            ->json('data.ordenVentaId');

        $this->putJson("/api/ordenes/{$id}", $this->cuerpo([$this->linea('El vampiro', ModalidadLibro::FISICA, 2)]))
            ->assertOk()->assertJsonPath('data.montoTotal', '560.00')->assertJsonCount(1, 'data.detalles');

        $this->getJson("/api/ordenes/{$id}")->assertOk()->assertJsonPath('data.detalles.0.titulo', 'El vampiro');

        $this->deleteJson("/api/ordenes/{$id}")->assertNoContent();
        $this->getJson("/api/ordenes/{$id}")->assertNotFound();
        $this->assertSoftDeleted('ordenesVenta', ['ordenVentaId' => $id], deletedAtColumn: 'fechaEliminacion');
        $this->deleteJson('/api/ordenes/999999')->assertNotFound();
    }

    public function test_no_elimina_orden_confirmada(): void
    {
        $id = OrdenVenta::whereHas('estado', fn ($q) => $q->where('codigo', EstadoOrden::CONFIRMADA))->firstOrFail()->ordenVentaId;

        $this->deleteJson("/api/ordenes/{$id}")->assertUnprocessable()->assertJsonValidationErrors(['estado']);
    }
}
