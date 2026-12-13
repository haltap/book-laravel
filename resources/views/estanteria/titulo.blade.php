@extends('layouts.app')

@section('title', $licencia->libro->titulo)

@php
    $libro = $licencia->libro;
    $etapa = ['SIN_INICIAR' => 'Sin iniciar', 'EN_PROGRESO' => 'En progreso', 'TERMINADO' => 'Terminado'][$licencia->etapaLectura];
    $boton = match ($licencia->etapaLectura) {
        'SIN_INICIAR' => 'Leer',
        'TERMINADO' => 'Volver a leer',
        default => 'Continuar en la página '.max(1, $licencia->paginaActual),
    };
@endphp

@section('content')
    <nav class="text-sm"><a href="{{ route('estanteria.biblioteca') }}" class="inline-flex min-h-10 items-center gap-1 text-bosque-800 hover:underline"><x-heroicon-o-arrow-left class="size-4" aria-hidden="true" />Mi biblioteca</a></nav>

    <div class="mt-3 grid items-start gap-8 lg:grid-cols-[20rem_1fr]" @if ($hayArchivo) data-ficha data-archivo="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}" data-leer="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" data-pagina="{{ $licencia->paginaActual }}" data-porcentaje="{{ (float) $licencia->porcentajeAvance }}" @endif>
        {{-- Portada prominente sobre un fondo con su color; a la par del contenido en escritorio. --}}
        <div class="lg:sticky lg:top-24">
            <div class="portada-ambiente rounded-2xl px-10 py-8" @if ($color = \App\Support\ColorPortada::de($libro)) style="--ambiente: {{ $color }}" data-color-portada="{{ $color }}" @endif>
                <x-portada :libro="$libro" detalle class="mx-auto w-48 border border-bosque-900/20 shadow-xl sm:w-52" />
            </div>
            @if ($hayArchivo)
                <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-4 w-full py-3 text-base">
                    <x-heroicon-o-book-open class="size-5" aria-hidden="true" />{{ $boton }}
                </a>
                <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="mt-3" />
            @else
                <p class="tarjeta mt-4 p-4 text-sm text-stone-700">El archivo de este libro todavía no está disponible. Comuníquese con la librería.</p>
            @endif
        </div>

        <div class="min-w-0">
            <h1 class="text-3xl font-semibold sm:text-4xl">{{ $libro->titulo }}</h1>
            <p class="mt-1 text-lg text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
            <ul class="mt-4 flex flex-wrap gap-2 text-sm font-semibold">
                <li class="rounded-full border border-bosque-200 bg-white px-3 py-1">{{ $libro->categoria->nombre }}</li>
                <li class="rounded-full border border-tierra bg-white px-3 py-1 text-tierra-oscura">Edición digital · 1 licencia</li>
                <li class="rounded-full bg-bosque-100 px-3 py-1 text-bosque-700">{{ $etapa }}</li>
            </ul>

            @if ($libro->sinopsis)
                <h2 class="mt-8 flex items-center gap-2 text-2xl font-semibold"><x-heroicon-o-document-text class="size-6 text-tierra" aria-hidden="true" />Resumen</h2>
                <p class="mt-2 max-w-prose whitespace-pre-line leading-relaxed text-stone-800">{{ $libro->sinopsis }}</p>
            @endif

            @if ($hayArchivo)
                <section class="mt-8" aria-labelledby="titulo-contenido">
                    <h2 id="titulo-contenido" class="flex items-center gap-2 text-2xl font-semibold"><x-heroicon-o-list-bullet class="size-6 text-tierra" aria-hidden="true" />Contenido</h2>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-semibold" data-partes-estado role="status">Preparando el contenido…</p>
                        <div class="flex rounded-full border border-bosque-500 bg-white p-1 text-sm font-semibold">
                            <button type="button" data-orden="inicio" aria-pressed="true" class="min-h-9 rounded-full px-3 aria-pressed:bg-bosque-700 aria-pressed:text-white">Desde el principio</button>
                            <button type="button" data-orden="final" aria-pressed="false" class="min-h-9 rounded-full px-3 aria-pressed:bg-bosque-700 aria-pressed:text-white">Desde el final</button>
                        </div>
                    </div>
                    <p data-error hidden role="alert" class="mt-3 text-sm text-red-700">No se pudo cargar el contenido. Puede abrir el libro con el botón «Leer».</p>
                    <ol class="mt-3 grid gap-3" data-partes></ol>
                    <template>
                        <li>
                            <a class="tarjeta flex items-center gap-4 p-3 transition duration-200 hover:border-bosque-300 hover:bg-bosque-50 hover:shadow-md">
                                <canvas width="64" height="86" aria-hidden="true" class="h-auto w-16 shrink-0 rounded border border-bosque-200 bg-white"></canvas>
                                <span class="min-w-0 flex-1">
                                    <span data-numero class="block text-sm font-semibold text-tierra-oscura"></span>
                                    <span data-titulo class="block truncate font-semibold"></span>
                                    <span data-marca class="mt-1 inline-block rounded-full px-2 py-0.5 text-xs font-semibold"></span>
                                </span>
                                <x-heroicon-o-chevron-right class="size-5 shrink-0 text-bosque-600" aria-hidden="true" />
                            </a>
                        </li>
                    </template>
                    <noscript><p class="mt-3 text-sm">Active JavaScript para ver la lista de partes.</p></noscript>
                </section>
            @endif
        </div>
    </div>
    @if ($hayArchivo)
        @vite('resources/js/lector.js')
    @endif
@endsection
