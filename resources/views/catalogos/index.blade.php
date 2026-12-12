@extends('layouts.app')

@section('title', $catalogo->titulo())

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">{{ $catalogo->titulo() }}</h1>
        <a href="{{ route($catalogo->clave().'.create') }}" class="boton-primario">Agregar {{ $catalogo->singular() }}</a>
    </div>

    <div class="mt-6">
        <x-barra-filtros :action="route($catalogo->clave().'.index')" region="catalogo-region" :etiqueta="'Buscar en '.mb_strtolower($catalogo->titulo())"
                         :ayuda="$catalogo->ayudaBusqueda()" :filtros="$filtros" :span="count($catalogo->filtros()) * 2" :por-pagina="! in_array($catalogo->clave(), ['autores', 'clientes', 'proveedores'], true)"
                         :ordenes="collect($catalogo->ordenes())->map(fn ($o) => $o[0])->all()">
            @foreach ($catalogo->filtros() as $nombre => $filtro)
                <x-filtro :name="$nombre" :label="$filtro['etiqueta']" :valor="$filtros[$nombre] ?? ''" :opciones="$filtro['opciones']" />
            @endforeach
        </x-barra-filtros>
    </div>

    <div id="catalogo-region" data-list-region class="mt-4">
        @include('catalogos._tabla')
    </div>
@endsection
