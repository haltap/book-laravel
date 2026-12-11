@extends('layouts.app')

@section('title', $libro->titulo)

@php
    $licenciaId = $digitales['propias']->get($libro->libroId);
    $pedido = $digitales['enCurso']->get($libro->libroId);
    $enCarrito = array_key_exists("{$libro->libroId}-DIGITAL", session('carrito', []));
    $opciones = array_filter([
        'FISICA' => $libro->formato->permiteFisico && $libro->existenciasFisicas > 0 ? 'Agregar libro físico' : null,
        'DIGITAL' => $libro->formato->permiteDigital && ! $licenciaId && ! $pedido && ! $enCarrito ? 'Agregar versión digital' : null,
    ]);
@endphp

@section('content')
    @php $comprador = auth()->user() && ! auth()->user()->esAdmin() && auth()->user()->hasVerifiedEmail(); @endphp
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('tienda') }}" class="inline-flex min-h-10 items-center gap-1 hover:underline"><x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />Volver al catálogo</a></nav>

    @error('carrito')<p role="alert" class="mt-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror

    <article class="tarjeta mt-3 grid max-w-4xl gap-8 p-6 sm:grid-cols-[16rem_1fr] sm:p-8">
        <div class="group mx-auto w-48 self-start sm:w-full"><x-portada :libro="$libro" detalle /></div>
        <div>
        <p class="text-xs uppercase tracking-wide text-stone-500">{{ $libro->categoria->nombre }}</p>
        <h1 class="mt-1 text-3xl font-semibold">{{ $libro->titulo }}</h1>
        <p class="text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
        <p class="mt-3 text-sm text-stone-500">ISBN {{ $libro->isbn }} · {{ $libro->formato->nombre }} · {{ $libro->textoExistencias }}</p>
        <p class="mt-3 text-2xl font-semibold tabular-nums text-tierra-oscura">L {{ number_format($libro->precioVenta, 2) }}</p>
        <p class="text-xs text-stone-500">El ISV se calcula en la factura.</p>

        @if ($libro->sinopsis)
            <p class="mt-4 max-w-prose whitespace-pre-line leading-relaxed text-stone-800">{{ $libro->sinopsis }}</p>
        @endif

        @if (auth()->user()?->esAdmin())
            <p class="mt-4 text-sm text-stone-600">Está en una cuenta del personal: las compras se hacen con una cuenta de cliente.</p>
        @else
            @if ($licenciaId)
                <div class="mt-4 flex flex-wrap items-center gap-3 rounded-lg bg-bosque-100 p-3">
                    <p class="flex items-center gap-2 font-semibold text-bosque-800"><x-heroicon-o-check-circle class="size-5" aria-hidden="true" />Ya en su biblioteca</p>
                    <a href="{{ route('estanteria.titulo', $licenciaId) }}" class="boton-primario">Leer ahora</a>
                </div>
            @elseif ($pedido)
                <p class="mt-4 rounded-lg bg-bosque-100 p-3 text-sm">Ya pidió la edición digital (pedido {{ $pedido->numeroOrden }}). Se activará al registrar el pago.</p>
            @elseif ($enCarrito)
                <p class="mt-4 rounded-lg bg-bosque-100 p-3 text-sm">La edición digital ya está en su <a href="{{ route('carrito.index') }}" class="underline">carrito</a>.</p>
            @elseif ($libro->formato->permiteDigital)
                <p class="mt-4 text-sm font-semibold text-tierra-oscura">Edición digital · 1 licencia</p>
            @endif
            <div class="mt-4 flex flex-wrap gap-2">
                @forelse ($opciones as $modalidad => $texto)
                    {{-- Sin sesión, el servidor pide iniciarla y luego regresa a este libro. --}}
                    <form method="POST" action="{{ route('carrito.agregar') }}" @if ($comprador) data-carrito @endif>
                        @csrf
                        <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                        <input type="hidden" name="modalidad" value="{{ $modalidad }}">
                        <button type="submit" class="{{ $loop->first ? 'boton-primario' : 'boton-secundario' }}"><x-heroicon-o-shopping-bag class="size-5" aria-hidden="true" />{{ $texto }}</button>
                    </form>
                @empty
                    @if (! $libro->formato->permiteDigital)
                        <p class="text-sm text-stone-600">Este libro está agotado.</p>
                    @endif
                @endforelse
            </div>
            <div class="mt-3 flex flex-wrap gap-2">
                <form method="POST" action="{{ route('estanteria.guardar') }}">
                    @csrf
                    <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                    <input type="hidden" name="tipo" value="FAVORITO">
                    <button type="submit" class="boton-secundario"><x-heroicon-o-heart class="size-5" aria-hidden="true" />Guardar en favoritos</button>
                </form>
                @if ($libro->formato->permiteFisico && $libro->existenciasFisicas === 0)
                    <form method="POST" action="{{ route('estanteria.guardar') }}">
                        @csrf
                        <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                        <input type="hidden" name="tipo" value="EN_ESPERA">
                        <button type="submit" class="boton-secundario"><x-heroicon-o-bell class="size-5" aria-hidden="true" />Avisarme cuando haya existencias</button>
                    </form>
                @endif
            </div>
            @error('tipo')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            @error('libroId')<p role="alert" class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
            @guest
                <p class="mt-2 text-xs text-stone-500">Para comprar necesita <a href="{{ route('login') }}" class="underline">iniciar sesión</a> o <a href="{{ route('registro') }}" class="underline">registrarse</a>.</p>
            @endguest
        @endif
        </div>
    </article>
@endsection
