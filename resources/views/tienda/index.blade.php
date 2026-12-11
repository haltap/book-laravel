@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <header class="relative overflow-hidden rounded-2xl bg-tinta px-6 py-8 sm:px-10 sm:py-12">
        <p class="text-sm font-medium uppercase tracking-widest text-amber-300">Librería y kiosco digital</p>
        <h1 class="mt-2 max-w-xl text-3xl font-semibold text-white sm:text-5xl">Encuentre su próxima lectura</h1>
        <p class="mt-3 max-w-lg text-stone-200">Libros físicos y digitales. Explore sin cuenta; inicie sesión cuando quiera llevarse uno.</p>
        <span aria-hidden="true" class="absolute -right-10 -top-10 hidden size-40 rounded-full sm:block border-[1.75rem] border-coral/80"></span>
    </header>

    <section class="tarjeta mt-6 p-4">
        <form method="GET" action="{{ route('tienda.index') }}" data-list-form data-region="catalogo-region"
              class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6" role="search" aria-label="Buscar libros">
            <div class="sm:col-span-2">
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="Título, autor o ISBN" class="campo" autocomplete="off">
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
                <button type="submit" class="boton-primario">Buscar</button>
                <a href="{{ route('tienda.index') }}" class="boton-secundario" data-list-limpiar>Limpiar</a>
            </div>
        </form>
        <p data-list-status aria-live="polite" class="mt-2 min-h-5 text-xs text-stone-500"></p>
    </section>

    <div id="catalogo-region" data-list-region class="mt-4">
        @include('tienda._lista')
    </div>
@endsection
