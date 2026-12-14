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
            <p class="rotulo-modulo">Ejemplar de su biblioteca</p>
            <h1 class="text-3xl font-semibold sm:text-4xl">{{ $libro->titulo }}</h1>
            <p class="mt-1 text-lg italic text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
            <dl class="signatura">
                <div><dt>Estante</dt><dd>{{ $libro->categoria->nombre }}</dd></div>
                <div><dt>Edición</dt><dd>Edición digital · 1 licencia</dd></div>
                <div><dt>Lectura</dt><dd><span class="estampilla">{{ $etapa }}</span></dd></div>
            </dl>

            @if ($libro->sinopsis)
                <section class="hoja-resumen" aria-labelledby="titulo-resumen">
                    <h2 id="titulo-resumen" class="titulo-capitulo">Resumen</h2>
                    <p @class(['capitular' => mb_strlen($libro->sinopsis) > 160, 'max-w-prose whitespace-pre-line leading-relaxed text-stone-800'])>{{ $libro->sinopsis }}</p>
                </section>
            @endif

            @if ($hayArchivo)
                <section class="mt-8" aria-labelledby="titulo-contenido">
                    <h2 id="titulo-contenido" class="titulo-capitulo">Contenido</h2>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm font-semibold" data-partes-estado role="status">Preparando el contenido…</p>
                        <div class="flex rounded-full border border-bosque-500 bg-white p-1 text-sm font-semibold">
                            <button type="button" data-orden="inicio" aria-pressed="true" class="min-h-9 rounded-full px-3 aria-pressed:bg-bosque-700 aria-pressed:text-white">Desde el principio</button>
                            <button type="button" data-orden="final" aria-pressed="false" class="min-h-9 rounded-full px-3 aria-pressed:bg-bosque-700 aria-pressed:text-white">Desde el final</button>
                        </div>
                    </div>
                    <p data-error hidden role="alert" class="mt-3 text-sm text-red-700">No se pudo cargar el contenido. Puede abrir el libro con el botón «Leer».</p>
                    <ol class="indice" data-partes></ol>
                    <template>
                        <li>
                            <a class="entrada-indice">
                                <canvas width="64" height="86" aria-hidden="true" class="pagina-mini"></canvas>
                                <span class="min-w-0 flex-1">
                                    <span data-numero class="rotulo-modulo block"></span>
                                    <span class="linea-indice">
                                        <span data-titulo class="obra-titulo truncate"></span>
                                        <span class="puntos" aria-hidden="true"></span>
                                    </span>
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
