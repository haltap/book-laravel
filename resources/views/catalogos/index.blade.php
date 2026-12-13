@extends('layouts.app')

@section('title', $catalogo->titulo())

@section('content')
<div class="catalogo">
    @php
        [$icono, $rotulo] = [
            'libros' => ['book-open', 'Estantería'], 'categorias' => ['folder', 'Fichero'], 'etiquetas' => ['tag', 'Rotulado'],
            'autores' => ['pencil-square', 'Galería de plumas'], 'clientes' => ['users', 'Registro de lectores'], 'proveedores' => ['building-storefront', 'Casas editoras'],
        ][$catalogo->clave()] ?? ['squares-2x2', 'Catálogo'];
        $campos = $catalogo->filtros();
    @endphp
    <x-encabezado-modulo :titulo="$catalogo->titulo()" :rotulo="$rotulo" :icono="$icono" :nota="'Consulte, filtre y administre '.mb_strtolower($catalogo->titulo()).'.'">
        <a href="{{ route($catalogo->clave().'.create') }}" class="boton-primario"><x-heroicon-o-plus class="size-4" aria-hidden="true" />Agregar {{ $catalogo->singular() }}</a>
    </x-encabezado-modulo>

    <div class="talones mt-5">
        @include('catalogos._cifras', ['cifras' => $catalogo->estadisticas()])
    </div>

    <div class="mt-4">
        <x-barra-filtros :action="route($catalogo->clave().'.index')" region="catalogo-region" :etiqueta="'Buscar en '.mb_strtolower($catalogo->titulo())"
                         :ayuda="$catalogo->ayudaBusqueda()" :filtros="$filtros" :por-pagina="false"
                         :ordenes="collect($catalogo->ordenes())->map(fn ($o) => $o[0])->all()">
            @foreach ($campos as $nombre => $filtro)
                <x-filtro :name="$nombre" :label="$filtro['etiqueta']" :valor="$filtros[$nombre] ?? ''" :opciones="$filtro['opciones']" />
            @endforeach
        </x-barra-filtros>
    </div>

    <div id="catalogo-region" data-list-region class="mt-4">
        @include('catalogos._tabla')
    </div>
</div>
@endsection
