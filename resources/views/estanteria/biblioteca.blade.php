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

    @if ($total > 0)
        <form method="GET" action="{{ route('estanteria.biblioteca') }}" role="search" aria-label="Buscar en mi biblioteca" class="tarjeta mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_1fr_auto]">
            <div>
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" type="search" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="100" placeholder="Título o autor" class="campo">
            </div>
            <div>
                <label for="estado" class="etiqueta">Estado</label>
                <select id="estado" name="estado" class="campo">
                    <option value="">Todos</option>
                    @foreach (['nuevo' => 'Sin empezar', 'leyendo' => 'Leyendo', 'terminado' => 'Terminados'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="saga" class="etiqueta">Saga o serie</label>
                <select id="saga" name="saga" class="campo" @disabled($sagas->isEmpty())>
                    <option value="">{{ $sagas->isEmpty() ? 'Sin sagas' : 'Todas' }}</option>
                    @foreach ($sagas as $saga)
                        <option value="{{ $saga }}" @selected(($filtros['saga'] ?? '') === $saga)>{{ $saga }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="orden" class="etiqueta">Ordenar por</label>
                <select id="orden" name="orden" class="campo">
                    @foreach (['reciente' => 'Leídos recientemente', 'titulo' => 'Título A–Z', 'avance' => 'Mayor avance', 'saga' => 'Saga y tomo'] as $valor => $texto)
                        <option value="{{ $valor }}" @selected(($filtros['orden'] ?? 'reciente') === $valor)>{{ $texto }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="boton-primario">Filtrar</button>
                @if (array_filter($filtros))
                    <a href="{{ route('estanteria.biblioteca') }}" class="boton-secundario">Limpiar filtros</a>
                @endif
            </div>
        </form>
    @endif

    @if ($licencias->isEmpty() && $total > 0)
        <div class="tarjeta mt-6 grid justify-items-center gap-2 px-4 py-10 text-center">
            <p class="font-medium">Ningún libro de su biblioteca coincide con esos filtros.</p>
            <a href="{{ route('estanteria.biblioteca') }}" class="boton-primario">Ver todos mis libros</a>
        </div>
    @elseif ($licencias->isEmpty())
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
                    <div class="relative">
                        <a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" tabindex="-1" aria-hidden="true"><x-portada :libro="$licencia->libro" /></a>
                        @if ((float) $licencia->porcentajeAvance >= 100)<span class="insignia absolute left-1 top-1 bg-bosque-700 text-white">Terminado</span>@endif
                    </div>
                    <h2 class="mt-3 text-base font-semibold leading-snug"><a href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->libro->titulo }}</a></h2>
                    <p class="text-sm text-stone-600">{{ $licencia->libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
                    @if ($licencia->libro->saga)<p class="text-xs text-tierra-oscura">{{ $licencia->libro->saga }} · tomo {{ $licencia->libro->numeroTomo }}</p>@endif
                    <div class="mt-auto pt-3">
                        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" />
                        <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-2 w-full">
                            <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ (float) $licencia->porcentajeAvance >= 100 ? 'Releer' : ((float) $licencia->porcentajeAvance > 0 ? 'Continuar' : 'Leer ahora') }}<span class="sr-only"> {{ $licencia->libro->titulo }}</span>
                        </a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
