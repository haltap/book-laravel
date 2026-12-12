<?php

namespace Tests\Feature;

use App\Models\Etiqueta;
use App\Models\Libro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EtiquetasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::firstOrFail();
        $this->actingAs($this->admin);
    }

    public function test_crear_editar_buscar_y_rechazar_duplicadas(): void
    {
        $this->post('/etiquetas', ['nombre' => '  Slice   of life ', 'descripcion' => 'Cotidiano'])->assertRedirect();
        $etiqueta = Etiqueta::where('nombre', 'Slice of life')->firstOrFail();
        $this->assertSame($this->admin->id, (int) $etiqueta->creadoPor);

        $this->put("/etiquetas/{$etiqueta->etiquetaId}", ['nombre' => 'Cotidiano', 'descripcion' => ''])->assertRedirect();
        $this->assertSame('Cotidiano', $etiqueta->fresh()->nombre);

        $this->post('/etiquetas', ['nombre' => 'cotidiano'])->assertSessionHasErrors('nombre');
        $this->get('/etiquetas?q=cotid')->assertOk()->assertSee('Cotidiano');
        $this->get('/etiquetas?uso=SIN_LIBROS&orden=mas')->assertOk()->assertSee('Cotidiano');
    }

    public function test_no_se_elimina_una_etiqueta_con_libros_y_se_elimina_al_quitarla(): void
    {
        $libro = Libro::firstOrFail();
        $etiqueta = Etiqueta::create(['nombre' => 'Temporal']);
        $libro->etiquetas()->attach($etiqueta->etiquetaId);

        $this->get("/etiquetas/{$etiqueta->etiquetaId}")->assertOk()
            ->assertSee($libro->titulo, false)->assertSee('Primero quite la etiqueta', false);

        $this->from('/etiquetas')->delete("/etiquetas/{$etiqueta->etiquetaId}")
            ->assertSessionHasErrors(['estado' => 'No se puede eliminar «Temporal»: está asignada a 1 libro. Primero quite la etiqueta de ese libro.']);
        $this->assertNotSoftDeleted($etiqueta);

        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/etiquetas/{$etiqueta->etiquetaId}")->assertUnprocessable();

        $this->delete("/etiquetas/{$etiqueta->etiquetaId}/libros/{$libro->libroId}")->assertRedirect("/etiquetas/{$etiqueta->etiquetaId}");
        $this->assertFalse($libro->etiquetas()->whereKey($etiqueta->etiquetaId)->exists());

        $this->delete("/etiquetas/{$etiqueta->etiquetaId}")->assertRedirect();
        $this->assertSoftDeleted($etiqueta);
    }

    public function test_el_libro_asigna_y_quita_etiquetas_desde_su_edicion(): void
    {
        $libro = Libro::with('autores')->firstOrFail();
        $a = Etiqueta::create(['nombre' => 'Alfa']);
        $datos = fn (array $extra) => $extra + [
            'isbn' => $libro->isbn, 'titulo' => $libro->titulo, 'categoriaId' => $libro->categoriaId, 'formatoLibroId' => $libro->formatoLibroId,
            'precioVenta' => $libro->precioVenta, 'editorial' => $libro->editorial ?? 'Ed', 'anioPublicacion' => $libro->anioPublicacion ?? 2020,
            'paginas' => $libro->paginas ?? 100, 'autores' => $libro->autores->pluck('autorId')->all(), 'saga' => $libro->saga, 'numeroTomo' => $libro->numeroTomo,
        ];

        $this->get("/libros/{$libro->libroId}/edit")->assertOk()->assertSee('chip-opcion', false);
        $this->put("/libros/{$libro->libroId}", $datos(['etiquetas' => ['', $a->etiquetaId], 'etiquetasNuevas' => 'Beta, alfa , Gamma']))->assertRedirect();
        $this->assertEqualsCanonicalizing(['Alfa', 'Beta', 'Gamma'], $libro->fresh()->listaEtiquetas());

        $this->put("/libros/{$libro->libroId}", $datos(['etiquetas' => ['']]))->assertRedirect();
        $this->assertSame([], $libro->fresh()->listaEtiquetas());
        $this->get('/libros?q=nada')->assertOk();
    }
}
