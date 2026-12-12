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

    public function test_la_ficha_del_libro_ya_no_usa_el_fondo_difuminado(): void
    {
        $libro = Libro::firstOrFail();
        $this->get('/tienda/'.$libro->libroId)->assertOk()->assertDontSee('blur-2xl', false);
    }

    public function test_mi_cuenta_muestra_el_avatar_actual(): void
    {
        $this->actingAs(User::where('email', 'cliente@book.test')->firstOrFail());
        $this->get('/mi-cuenta')->assertOk()->assertSee('Imagen actual');
    }
}
