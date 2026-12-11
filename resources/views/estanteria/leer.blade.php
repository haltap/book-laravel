@extends('layouts.app')

@section('title', "Leyendo {$licencia->libro->titulo}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ route('estanteria.index') }}" class="hover:underline">Mi estantería</a> /</nav>
    <div class="mt-1 flex flex-wrap items-end justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">{{ $licencia->libro->titulo }}</h1>
        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="w-56" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-[1fr_16rem]">
        <section class="tarjeta overflow-hidden" aria-label="Libro">
            @if ($hayArchivo)
                <iframe src="{{ route('estanteria.archivo', $licencia->licenciaLecturaId) }}#page={{ max(1, $licencia->paginaActual) }}"
                        title="{{ $licencia->libro->titulo }}" class="h-[75vh] w-full bg-stone-100"></iframe>
            @else
                <p class="px-4 py-16 text-center text-stone-600">El archivo de este libro todavía no está disponible. Comuníquese con la librería.</p>
            @endif
        </section>

        <form method="POST" action="{{ route('estanteria.avance', $licencia->licenciaLecturaId) }}" class="tarjeta grid h-fit gap-4 p-4" novalidate>
            @csrf
            @method('PUT')
            <h2 class="font-semibold">Guardar avance</h2>
            @include('licencias._avance')
            <button type="submit" class="boton-primario">Guardar</button>
        </form>
    </div>
@endsection
