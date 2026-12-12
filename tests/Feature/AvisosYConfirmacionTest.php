<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Modal de confirmación propio y avisos uniformes (sin cuadros nativos del navegador). */
class AvisosYConfirmacionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_el_mensaje_de_exito_usa_el_aviso_con_icono_y_cierre(): void
    {
        $admin = User::where('email', 'admin@book.test')->firstOrFail();

        $this->actingAs($admin)->withSession(['status' => 'Cambios guardados.'])->get('/libros')
            ->assertOk()->assertSee('data-aviso', false)->assertSee('role="status"', false)
            ->assertSee('Cambios guardados.')->assertSee('Cerrar aviso');
    }

    public function test_el_modal_de_confirmacion_esta_en_la_pagina_y_los_formularios_lo_piden(): void
    {
        $admin = User::where('email', 'admin@book.test')->firstOrFail();

        $this->actingAs($admin)->get('/facturas/1')->assertOk()
            ->assertSee('<dialog id="confirmar"', false)
            ->assertSee('data-confirmar="¿Anular la factura', false);
    }

    public function test_el_codigo_ya_no_usa_dialogos_nativos(): void
    {
        $codigo = '';
        foreach (['resources/views', 'resources/js'] as $carpeta) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(base_path($carpeta), \FilesystemIterator::SKIP_DOTS)) as $archivo) {
                if (in_array($archivo->getExtension(), ['php', 'js'], true) && ! str_ends_with($archivo->getFilename(), 'confirmacion.js')) {
                    $codigo .= file_get_contents($archivo->getPathname());
                }
            }
        }

        $this->assertDoesNotMatchRegularExpression('/\b(window\.)?(confirm|alert|prompt)\(/', $codigo);
        $this->assertStringNotContainsString('onsubmit="return confirm', $codigo);
    }
}
