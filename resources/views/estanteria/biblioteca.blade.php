@extends('layouts.app')

@section('title', 'Mi biblioteca')

@section('content')
    <h1 class="flex items-center gap-2 text-2xl font-semibold"><x-heroicon-o-building-library class="size-7 text-bosque-700" aria-hidden="true" />Mi biblioteca digital</h1>

    @if ($enCurso->isNotEmpty())
        <section class="mt-6 rounded-xl border border-bosque-200 bg-bosque-100 p-4" aria-labelledby="titulo-curso">
            <h2 id="titulo-curso" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-clock class="size-5" aria-hidden="true" />Esperando pago</h2>
            <ul class="mt-2 grid gap-2 text-sm">
                @foreach ($enCurso as $libroId => $orden)
                    <li class="flex flex-wrap justify-between gap-2 rounded-lg bg-white px-3 py-2">
                        <span class="font-medium">{{ $orden->detalles->firstWhere('libroId', $libroId)?->libro?->titulo }}</span>
                        <a href="{{ route('pedidos.index') }}" class="text-bosque-800 underline">Pedido {{ $orden->numeroOrden }}</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($licencias->isEmpty())
        <div class="tarjeta mt-6 grid justify-items-center gap-3 px-4 py-12 text-center">
            <span class="grid size-20 place-items-center rounded-full bg-bosque-100 text-bosque-700"><x-heroicon-o-book-open class="size-10" aria-hidden="true" /></span>
            <p class="font-medium">Todavía no tiene libros digitales.</p>
            <p class="text-sm text-stone-600">Aparecen aquí cuando se registra el pago de su pedido.</p>
            <a href="{{ route('tienda.index') }}" class="boton-primario">Explorar el catálogo</a>
        </div>
    @else
        <ul class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($licencias as $licencia)
                <li class="group tarjeta flex flex-col p-3 transition duration-200 hover:-translate-y-1 hover:border-bosque-300 hover:shadow-lg">
                    <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" tabindex="-1" aria-hidden="true"><x-portada :libro="$licencia->libro" /></a>
                    <h2 class="mt-3 text-base font-semibold leading-snug"><a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->libro->titulo }}</a></h2>
                    <p class="text-sm text-stone-600">{{ $licencia->libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
                    <div class="mt-auto pt-3">
                        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" />
                        <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-2 w-full">
                            <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ (float) $licencia->porcentajeAvance > 0 ? 'Continuar' : 'Leer' }}<span class="sr-only"> {{ $licencia->libro->titulo }}</span>
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
