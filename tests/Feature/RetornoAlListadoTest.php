<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\ReposicionInventario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RetornoAlListadoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->withoutVite();
        $this->seed();
        $this->actingAs(User::firstOrFail());
    }

    public function test_el_detalle_vuelve_al_listado_con_sus_filtros_y_pagina(): void
    {
        $id = ReposicionInventario::firstOrFail()->reposicionInventarioId;

        $this->get('/reposiciones?estado=CONFIRMADA&per_page=10&page=2')->assertOk();

        $this->get("/reposiciones/{$id}")->assertOk()->assertSee('estado=CONFIRMADA&amp;page=2&amp;per_page=10', false);
        $this->get('/reposiciones/create')->assertSee('page=2', false);
    }

    public function test_un_listado_con_error_no_reemplaza_el_recordado(): void
    {
        $this->get('/ordenes?estado=PENDIENTE')->assertOk();
        $this->get('/ordenes?estado=NOEXISTE')->assertRedirect();

        $this->get('/ordenes/create')->assertSee('ordenes?estado=PENDIENTE', false);
    }

    public function test_sin_listado_previo_vuelve_al_listado_limpio(): void
    {
        $this->get('/seguimientos/create')->assertSee('href="'.route('seguimientos.index').'"', false);
    }

    public function test_tras_eliminar_conserva_filtros_en_la_primera_pagina(): void
    {
        $id = ReposicionInventario::whereHas('estado', fn ($q) => $q->where('codigo', 'BORRADOR'))->firstOrFail()->reposicionInventarioId;
        $this->get('/reposiciones?estado=BORRADOR&per_page=10&page=2')->assertOk();

        $this->delete("/reposiciones/{$id}")->assertRedirect(url('/reposiciones').'?estado=BORRADOR&per_page=10');
    }

    public function test_texto_de_existencias_distingue_agotado_y_pocas_unidades(): void
    {
        $libro = Libro::with('formato')->where('titulo', 'El vampiro')->firstOrFail();

        $libro->existenciasFisicas = 0;
        $this->assertSame('agotado', $libro->textoExistencias);
        $libro->existenciasFisicas = Libro::POCAS_UNIDADES;
        $this->assertSame('pocas unidades: 3', $libro->textoExistencias);
        $libro->existenciasFisicas = 12;
        $this->assertSame('12 en existencia', $libro->textoExistencias);
        $this->assertSame('solo digital', Libro::with('formato')->where('titulo', 'Bases de datos con MySQL')->firstOrFail()->textoExistencias);
    }
}
