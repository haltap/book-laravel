@extends('layouts.app')

@section('title', $catalogo->titulo())

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">{{ $catalogo->titulo() }}</h1>
        <a href="{{ route($catalogo->clave().'.create') }}" class="boton-primario">Agregar {{ $catalogo->singular() }}</a>
    </div>

    <section class="tarjeta mt-6 p-4">
        <form method="GET" action="{{ route($catalogo->clave().'.index') }}" data-list-form data-region="catalogo-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar en {{ mb_strtolower($catalogo->titulo()) }}">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="{{ $catalogo->ayudaBusqueda() }}" class="campo" autocomplete="off">
            </div>
            @foreach ($catalogo->filtros() as $nombre => $filtro)
                <div>
                    <label for="{{ $nombre }}" class="etiqueta">{{ $filtro['etiqueta'] }}</label>
                    <select id="{{ $nombre }}" name="{{ $nombre }}" class="campo">
                        <option value="">Todos</option>
                        @foreach ($filtro['opciones'] as $valor => $texto)
                            <option value="{{ $valor }}" @selected((string) ($filtros[$nombre] ?? '') === (string) $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div>
                <label for="per_page" class="etiqueta">Por página</label>
                <select id="per_page" name="per_page" class="campo">
                    @foreach (\App\Http\Requests\ListadoRequest::POR_PAGINA as $n)
                        <option value="{{ $n }}" @selected((int) ($filtros['per_page'] ?? 15) === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6 lg:justify-end">
                <button type="submit" class="boton-primario">Buscar</button>
                <a href="{{ route($catalogo->clave().'.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    <div id="catalogo-region" data-list-region class="mt-4">
        @include('catalogos._tabla')
    </div>
@endsection
