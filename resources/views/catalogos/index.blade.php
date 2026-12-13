@extends('layouts.app')

@section('title', $catalogo->titulo())

@section('content')
<div class="catalogo">
    @php
        $iconos = ['libros' => 'book-open', 'categorias' => 'folder', 'etiquetas' => 'tag', 'autores' => 'pencil-square', 'clientes' => 'users', 'proveedores' => 'building-storefront'];
        $campos = $catalogo->filtros();
    @endphp
    <header class="flex flex-wrap items-center justify-between gap-3 pb-1">
        <div class="flex min-w-0 items-center gap-3">
            <span class="grid size-11 shrink-0 place-items-center rounded-xl bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.($iconos[$catalogo->clave()] ?? 'squares-2x2')" class="size-6" aria-hidden="true" /></span>
            <div class="min-w-0">
                <h1 class="truncate text-2xl font-semibold leading-tight tracking-tight">{{ $catalogo->titulo() }}</h1>
                <p class="text-sm text-stone-600">Consulte, filtre y administre {{ mb_strtolower($catalogo->titulo()) }}.</p>
            </div>
        </div>
        <a href="{{ route($catalogo->clave().'.create') }}" class="boton-primario"><x-heroicon-o-plus class="size-4" aria-hidden="true" />Agregar {{ $catalogo->singular() }}</a>
    </header>

    <div class="mt-5">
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
