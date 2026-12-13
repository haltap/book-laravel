<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Encabezados de catálogo, ficha sin fondo difuminado y avatar visible en «Mi cuenta». */
class CatalogosVisualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_todos_los_catalogos_tienen_encabezado_con_icono_y_sin_por_pagina(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        foreach (['libros', 'categorias', 'etiquetas', 'autores', 'clientes', 'proveedores'] as $ruta) {
            $this->get("/{$ruta}")->assertOk()->assertSee('Consulte, filtre y administre')->assertSee('data-list-form', false)->assertDontSee('Por página');
        }
    }

    public function test_la_ficha_del_libro_conserva_el_fondo_difuminado_de_la_portada(): void
    {
        $libro = Libro::firstOrFail();
        $libro->forceFill(['rutaPortada' => 'portadas/prueba.jpg'])->saveQuietly();
        $this->get('/tienda/'.$libro->libroId)->assertOk()->assertSee('blur-3xl', false)->assertSee('dark:opacity-70', false);
    }

    public function test_mi_cuenta_muestra_el_avatar_actual(): void
    {
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail());
        $this->get('/mi-cuenta')->assertOk()->assertSee('Imagen actual');
    }

    public function test_la_orden_nueva_y_los_reportes_ofrecen_listas_con_busqueda_y_resumen(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $this->get('/ordenes/create')->assertOk()->assertSee('data-buscable="Buscar cliente', false)->assertSee('data-buscable="Buscar libro', false)
            ->assertSee('data-orden-resumen', false)->assertSee('data-precio', false);
        $this->get('/reportes')->assertOk()->assertSee('Rango rápido')->assertSee('data-buscable="Buscar categoría', false);
    }

    public function test_formulario_de_libros_sin_hibrido_editorial_con_busqueda_y_autores_en_pastillas(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());

        $this->get('/libros/create')->assertOk()
            ->assertDontSee('>Híbrido</option>', false)
            ->assertSee('data-buscable="Buscar editorial', false)
            ->assertSee('name="editorialNueva"', false)
            ->assertSee('data-buscable-pastillas="Buscar autores', false);

        // Un libro que ya es híbrido conserva su formato al editarlo.
        $hibrido = Libro::whereHas('formato', fn ($f) => $f->where('codigo', 'HIBRIDO'))->firstOrFail();
        $this->get("/libros/{$hibrido->libroId}/edit")->assertOk()->assertSee('>Híbrido</option>', false);

        // Una editorial nueva se crea al guardar y aparece en la lista del siguiente libro.
        $base = Libro::whereHas('formato', fn ($f) => $f->where('codigo', 'FISICO'))->firstOrFail();
        $this->post('/libros', [
            'isbn' => '', 'titulo' => 'Libro con editorial nueva', 'categoriaId' => $base->categoriaId,
            'formatoLibroId' => $base->formatoLibroId, 'precioVenta' => 100, 'editorial' => '', 'editorialNueva' => '  Editorial   Nueva SA ',
            'anioPublicacion' => 2020, 'paginas' => 100, 'existenciasFisicas' => 2, 'autores' => ['', (string) $base->autores->first()->autorId],
        ])->assertSessionHasNoErrors();
        $this->assertSame('Editorial Nueva SA', Libro::where('titulo', 'Libro con editorial nueva')->value('editorial'));
        $this->get('/libros/create')->assertSee('Editorial Nueva SA');
    }

    public function test_autores_se_listan_como_tarjetas_y_sin_retrato_muestran_iniciales(): void
    {
        $this->actingAs(User::where('email', 'admin@book.test')->firstOrFail());
        $libro = Libro::with('autores')->firstOrFail();
        $libro->forceFill(['rutaPortada' => 'portadas/prueba.jpg'])->saveQuietly();
        $autor = $libro->autores->first();

        $this->get('/autores')->assertOk()->assertSee('aria-label="Autores"', false)
            ->assertDontSee("/portadas/{$libro->libroId}?m=1", false)
            ->assertDontSee("/autores/{$autor->autorId}/foto", false)
            ->assertSee(\App\Support\FichaCatalogo::iniciales($autor->nombreCompleto));
        $this->get('/autores/'.$autor->autorId)->assertOk()->assertSee('Portada de su obra');
    }
}
