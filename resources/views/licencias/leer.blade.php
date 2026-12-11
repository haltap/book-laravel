@extends('layouts.app')

@section('title', "Leyendo {$licencia->libro->titulo}")

@section('content')
    <nav class="text-sm text-stone-600">
        <a href="{{ \App\Support\Listado::url('licencias') }}" class="hover:underline">Licencias de lectura</a> /
        <a href="{{ route('licencias.show', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->codigoLicencia }}</a> /
    </nav>
    <div class="mt-1 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">{{ $licencia->libro->titulo }}</h1>
            <p class="text-sm text-stone-600">Lector virtual · {{ $licencia->cliente->nombreCompleto }} · acceso registrado {{ $licencia->fechaUltimoAcceso->format('d/m/Y H:i') }}</p>
        </div>
        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="w-56" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_16rem]">
        <section class="tarjeta overflow-hidden" aria-label="Libro">
            @if ($hayArchivo)
                <iframe src="{{ route('licencias.archivo', $licencia->licenciaLecturaId) }}#page={{ max(1, $licencia->paginaActual) }}"
                        title="{{ $licencia->libro->titulo }}" class="h-[75vh] w-full bg-stone-100"></iframe>
            @else
                <div class="px-4 py-16 text-center text-stone-600">
                    <p class="font-medium">El archivo digital de este libro no está cargado en el servidor.</p>
                    <p class="mt-1 text-sm">Ejecute <code>php artisan db:seed</code> para generar los ejemplares de muestra.</p>
                </div>
            @endif
        </section>

        <form method="POST" action="{{ route('licencias.update', $licencia->licenciaLecturaId) }}" class="tarjeta grid h-fit gap-4 p-4" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="desde_lector" value="1">
            <h2 class="font-semibold">Guardar avance</h2>
            @include('licencias._avance')
            <button type="submit" class="boton-primario">Guardar</button>
        </form>
    </div>
@endsection
