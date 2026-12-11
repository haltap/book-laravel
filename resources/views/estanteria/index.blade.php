@extends('layouts.app')

@section('title', 'Mi estantería')

@php use App\Models\Catalogos\EstadoLicencia; use App\Models\Catalogos\EstadoFactura; @endphp

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Mi estantería</h1>

    <section class="mt-6">
        <div class="flex flex-wrap items-center justify-between gap-2"><h2 class="text-xl font-semibold">Mis libros digitales</h2><a href="{{ route('estanteria.biblioteca') }}" class="text-sm text-bosque-800 underline">Ver mi biblioteca</a></div>
        @forelse ($libros as $licencia)
            <article class="tarjeta mt-3 flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
                <div>
                    <h3 class="font-semibold">{{ $licencia->libro->titulo }}</h3>
                    <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="mt-1 w-48" />
                </div>
                @if ($licencia->estado->codigo === EstadoLicencia::ACTIVA && $licencia->factura?->estado->codigo === EstadoFactura::PAGADA)
                    <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="boton-primario">Leer<span class="sr-only"> {{ $licencia->libro->titulo }}</span></a>
                @else
                    <span class="text-stone-600">Acceso no disponible</span>
                @endif
            </article>
        @empty
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">Aún no tiene libros digitales. Aparecen aquí cuando se paga su factura.</p>
        @endforelse
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-semibold">Favoritos y lista de espera</h2>
        @forelse ($guardados as $guardado)
            <article class="tarjeta mt-3 flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
                <div>
                    <h3 class="font-semibold"><a href="{{ route('tienda.show', $guardado->libroId) }}" class="hover:underline">{{ $guardado->libro->titulo }}</a></h3>
                    <p class="text-stone-600">{{ $guardado->tipo->nombre }} · {{ $guardado->libro->textoExistencias }}</p>
                </div>
                <form method="POST" action="{{ route('estanteria.quitar', $guardado->seguimientoLibroId) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-secundario">Quitar<span class="sr-only"> {{ $guardado->libro->titulo }}</span></button>
                </form>
            </article>
        @empty
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">No ha guardado libros. Use «Guardar en favoritos» en la ficha de un libro.</p>
        @endforelse
    </section>

    <section class="mt-8">
        <h2 class="text-xl font-semibold">Mis facturas</h2>
        @forelse ($facturas as $factura)
            <article class="tarjeta mt-3 flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
                <div>
                    <h3 class="font-semibold">{{ $factura->numeroFactura }}</h3>
                    <p class="text-stone-600">{{ $factura->fechaEmision->format('d/m/Y') }} · L {{ number_format($factura->total, 2) }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <x-estado-factura :estado="$factura->estado" />
                    <a href="{{ route('estanteria.factura', $factura->facturaId) }}" class="boton-secundario">Ver<span class="sr-only"> {{ $factura->numeroFactura }}</span></a>
                </div>
            </article>
        @empty
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">Todavía no tiene facturas.</p>
        @endforelse
    </section>
@endsection
