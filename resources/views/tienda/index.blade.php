@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <header class="grid overflow-hidden rounded-2xl border border-bosque-200 bg-linear-to-br from-bosque-100 via-bosque-50 to-white lg:grid-cols-[1fr_24rem]">
        <div class="px-6 py-8 sm:px-10 sm:py-12">
            <p class="flex items-center gap-2 text-sm font-semibold uppercase tracking-widest text-tierra-oscura"><x-heroicon-o-book-open class="size-5" aria-hidden="true" />Librería y kiosco digital</p>
            <h1 class="mt-3 max-w-xl text-3xl font-semibold sm:text-5xl">Encuentre su próxima lectura</h1>
            <p class="mt-3 max-w-lg text-tinta">Libros físicos y digitales. Explore sin cuenta; inicie sesión cuando quiera llevarse uno.</p>
            <a href="#catalogo-region" class="boton-primario mt-5">Explorar el catálogo<x-heroicon-o-arrow-down class="size-4" aria-hidden="true" /></a>
        </div>
        {{-- Composición: libros sobre un estante, con la misma paleta. --}}
        <div aria-hidden="true" class="hidden items-end justify-center bg-bosque-700 px-6 pt-8 lg:flex">
            <svg viewBox="0 0 220 160" class="w-full max-w-xs">
                <circle cx="146" cy="58" r="54" fill="#DCE8B4" opacity=".22"/>
                <g stroke="#1F3A26" stroke-width="2">
                    <rect x="30" y="52" width="24" height="94" rx="3" fill="#A7C957"/>
                    <rect x="56" y="34" width="30" height="112" rx="3" fill="#B08968"/>
                    <rect x="88" y="64" width="20" height="82" rx="3" fill="#FAF8F2"/>
                    <rect x="110" y="44" width="28" height="102" rx="3" fill="#6A994E"/>
                    <rect x="156" y="52" width="24" height="96" rx="3" fill="#DCE8B4" transform="rotate(-16 168 146)"/>
                </g>
                <path d="M34 66h16M60 50h22M60 128h22M114 60h20" stroke="#1F3A26" stroke-width="3" stroke-linecap="round"/>
                <rect x="10" y="146" width="200" height="8" rx="4" fill="#B08968"/>
            </svg>
        </div>
    </header>

    @php
        $iconos = ['Novela' => 'book-open', 'Tecnología' => 'cpu-chip', 'Historia' => 'building-library', 'Infantil y juvenil' => 'puzzle-piece', 'Poesía' => 'sparkles', 'Ciencia' => 'beaker', 'Desarrollo personal' => 'light-bulb', 'Literatura hondureña' => 'map-pin', 'Fantasía' => 'sparkles'];
        $elegida = (string) ($filtros['categoria'] ?? '');
    @endphp
    <nav aria-label="Categorías" class="-mx-1 mt-4 flex gap-2 overflow-x-auto p-1 text-sm [scrollbar-width:none]">
        @foreach ($categorias as $categoria)
            @php $activa = $elegida === (string) $categoria->categoriaId; @endphp
            <a href="{{ route('tienda.index', $activa ? [] : ['categoria' => $categoria->categoriaId]) }}" @if ($activa) aria-current="page" @endif
               class="enlace-nav border border-stone-200 bg-white">
                <x-dynamic-component :component="'heroicon-o-'.($iconos[$categoria->nombre] ?? 'tag')" class="size-4 !text-tierra" aria-hidden="true" />{{ $categoria->nombre }}
            </a>
        @endforeach
    </nav>

    <section class="tarjeta mt-3 p-4">
        <form method="GET" action="{{ route('tienda.index') }}" data-list-form data-region="catalogo-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar libros">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <div class="relative">
                    <x-heroicon-o-magnifying-glass class="pointer-events-none absolute left-3 top-1/2 mt-0.5 size-5 -translate-y-1/2 text-stone-500" aria-hidden="true" />
                    <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="Título, autor o ISBN" class="campo pl-10" autocomplete="off">
                </div>
            </div>
            <div>
                <label for="categoria" class="etiqueta">Categoría</label>
                <select id="categoria" name="categoria" class="campo">
                    <option value="">Todas</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->categoriaId }}" @selected((string) ($filtros['categoria'] ?? '') === (string) $categoria->categoriaId)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="disponibles" class="etiqueta">Mostrar</label>
                <select id="disponibles" name="disponibles" class="campo">
                    <option value="">Todo el catálogo</option>
                    <option value="1" @selected(($filtros['disponibles'] ?? '') == 1)>Solo disponibles</option>
                </select>
            </div>
            <div>
                <label for="orden" class="etiqueta">Ordenar</label>
                <select id="orden" name="orden" class="campo">
                    @foreach ($ordenes as $valor => $texto)
                        <option value="{{ $valor === 'titulo' ? '' : $valor }}" @selected(($filtros['orden'] ?? '') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="per_page" class="etiqueta">Por página</label>
                <select id="per_page" name="per_page" class="campo">
                    @foreach ($porPagina as $n)
                        <option value="{{ $n }}" @selected((int) ($filtros['per_page'] ?? 15) === $n)>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-6 lg:justify-end">
                <button type="submit" class="boton-primario"><x-heroicon-o-magnifying-glass class="size-4" aria-hidden="true" />Buscar</button>
                <a href="{{ route('tienda.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    <div id="catalogo-region" data-list-region class="mt-4">
        @include('tienda._lista')
    </div>
@endsection
