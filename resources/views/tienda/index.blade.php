@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <header class="relative overflow-hidden rounded-2xl bg-tinta px-6 py-8 sm:px-10 sm:py-12">
        <p class="text-sm font-medium uppercase tracking-widest text-amber-300">Librería y kiosco digital</p>
        <h1 class="mt-2 max-w-xl text-3xl font-semibold text-white sm:text-5xl">Encuentre su próxima lectura</h1>
        <p class="mt-3 max-w-lg text-stone-200">Libros físicos y digitales. Explore sin cuenta; inicie sesión cuando quiera llevarse uno.</p>
        {{-- Ilustración: libros sobre un estante, con la misma paleta. --}}
        <svg aria-hidden="true" viewBox="0 0 220 160" class="absolute bottom-6 right-8 hidden w-64 lg:block">
            <circle cx="150" cy="60" r="52" fill="#e4572e" opacity=".18"/>
            <g stroke="#2b1a2e" stroke-width="2">
                <rect x="30" y="52" width="24" height="94" rx="3" fill="#f2b84b"/>
                <rect x="56" y="34" width="30" height="112" rx="3" fill="#e4572e"/>
                <rect x="88" y="64" width="20" height="82" rx="3" fill="#fbf6ec"/>
                <rect x="110" y="44" width="28" height="102" rx="3" fill="#3f7d6a"/>
                <rect x="156" y="52" width="24" height="96" rx="3" fill="#b45309" transform="rotate(-16 168 146)"/>
            </g>
            <path d="M34 66h16M60 50h22M60 128h22M114 60h20" stroke="#2b1a2e" stroke-width="3" stroke-linecap="round"/>
            <rect x="12" y="146" width="196" height="7" rx="3.5" fill="#fbf6ec" opacity=".7"/>
        </svg>
    </header>

    @php
        $iconos = ['Novela' => 'book-open', 'Tecnología' => 'cpu-chip', 'Historia' => 'building-library', 'Infantil y juvenil' => 'puzzle-piece', 'Poesía' => 'sparkles', 'Ciencia' => 'beaker', 'Desarrollo personal' => 'light-bulb', 'Literatura hondureña' => 'map-pin'];
        $elegida = (string) ($filtros['categoria'] ?? '');
    @endphp
    <nav aria-label="Categorías" class="-mx-1 mt-4 flex gap-2 overflow-x-auto p-1 text-sm [scrollbar-width:none]">
        @foreach ($categorias as $categoria)
            @php $activa = $elegida === (string) $categoria->categoriaId; @endphp
            <a href="{{ route('tienda.index', $activa ? [] : ['categoria' => $categoria->categoriaId]) }}" @if ($activa) aria-current="page" @endif
               class="enlace-nav border border-stone-200 bg-white">
                <x-dynamic-component :component="'heroicon-o-'.($iconos[$categoria->nombre] ?? 'tag')" class="size-4" aria-hidden="true" />{{ $categoria->nombre }}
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
