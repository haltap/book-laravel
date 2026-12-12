@extends('layouts.app')

@section('title', $catalogo->nombre($registro))

@section('content')
<div class="mx-auto max-w-3xl">
    @php
        $imagen = $catalogo->imagen($registro);
        $esRespaldo = ! $imagen && ($imagen = $catalogo->imagenRespaldo($registro)) !== null;
        $relacionados = $catalogo->relacionados($registro);
    @endphp
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url($catalogo->clave()) }}" class="hover:underline">{{ $catalogo->titulo() }}</a> /</nav>
    <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $catalogo->nombre($registro) }}</h1>

    <div @class(['mt-4 grid max-w-3xl items-start gap-4', 'sm:grid-cols-[11rem_1fr]' => $imagen])>
        @if ($imagen)
            <div class="mx-auto w-44 sm:mx-0">
                @if ($registro instanceof \App\Models\Libro)
                    <x-portada :libro="$registro" detalle />
                @else
                    <img src="{{ $imagen }}" alt="Retrato de {{ $catalogo->nombre($registro) }}" width="352" height="469" loading="lazy" decoding="async" class="aspect-[3/4] w-full rounded-xl bg-bosque-100 object-cover shadow-md ring-1 ring-black/10 dark:ring-white/15">
                    @if ($esRespaldo)<p class="mt-1.5 text-center text-xs text-stone-600 sm:text-left">Portada de su obra</p>@endif
                @endif
            </div>
        @endif
        <dl class="tarjeta grid gap-4 p-5 text-sm sm:grid-cols-2">
            @foreach ($catalogo->detalle($registro) as $etiqueta => $valor)
                <div @class(['sm:col-span-2' => is_string($valor) && mb_strlen($valor) > 80])>
                    <dt class="text-stone-600">{{ $etiqueta }}</dt>
                    <dd class="font-medium">{{ $valor === null || $valor === '' ? '—' : $valor }}</dd>
                </div>
            @endforeach
        </dl>
    </div>

    @if ($registro instanceof \App\Models\Etiqueta)
        @php $libros = $registro->libros()->orderBy('titulo')->get(); @endphp
        <section class="tarjeta mt-4 max-w-3xl p-5" aria-labelledby="titulo-relacionados">
            <h2 id="titulo-relacionados" class="flex flex-wrap items-center gap-2 text-lg font-semibold">
                Libros con esta etiqueta <span class="insignia border border-bosque-300 bg-bosque-100 text-bosque-800">{{ $libros->count() }}</span>
            </h2>
            @if ($libros->isEmpty())
                <p class="mt-2 text-sm text-stone-600">Ningún libro tiene esta etiqueta: se puede eliminar.</p>
            @else
                <p class="aviso-restriccion mt-3" role="note">
                    <x-heroicon-o-lock-closed class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
                    <span>No se puede eliminar mientras esté asignada. <strong>Primero quite la etiqueta de {{ $libros->count() === 1 ? 'este libro' : 'estos libros' }}</strong> con el botón «Quitar» o desde su edición.</span>
                </p>
                <ul class="mt-3 divide-y divide-stone-100 text-sm">
                    @foreach ($libros as $libro)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                            <a href="{{ route('libros.show', $libro->libroId) }}" class="font-medium text-bosque-800 hover:underline">{{ $libro->titulo }}</a>
                            <span class="flex items-center gap-2">
                                <a href="{{ route('libros.edit', $libro->libroId) }}" class="text-stone-600 underline hover:text-tinta">Editar libro</a>
                                <form method="POST" action="{{ route('etiquetas.libros.quitar', [$registro->getKey(), $libro->libroId]) }}" data-confirmar="¿Quitar «{{ $registro->nombre }}» de «{{ $libro->titulo }}»?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="boton-secundario !px-2.5 !py-1 text-xs"><x-heroicon-o-x-mark class="size-3.5" aria-hidden="true" />Quitar<span class="sr-only"> de {{ $libro->titulo }}</span></button>
                                </form>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @elseif ($relacionados)
        <section class="tarjeta mt-4 max-w-3xl p-5" aria-labelledby="titulo-relacionados">
            <h2 id="titulo-relacionados" class="text-lg font-semibold">{{ $relacionados['titulo'] }}</h2>
            @if (empty($relacionados['items']))
                <p class="mt-2 text-sm text-stone-600">{{ $relacionados['vacio'] ?? 'Sin registros todavía.' }}</p>
            @else
                <ul class="mt-2 divide-y divide-stone-100 text-sm">
                    @foreach ($relacionados['items'] as $item)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-2">
                            @if ($item['url'] ?? null)<a href="{{ $item['url'] }}" class="font-medium text-bosque-800 hover:underline">{{ $item['texto'] }}</a>@else<span class="font-medium">{{ $item['texto'] }}</span>@endif
                            @isset($item['nota'])<span class="text-stone-600">{{ $item['nota'] }}</span>@endisset
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route($catalogo->clave().'.edit', $registro->getKey()) }}" class="boton-primario"><x-heroicon-o-pencil-square class="size-4" aria-hidden="true" />Editar</a>
        @if ($registro instanceof \App\Models\Etiqueta && $registro->libros()->exists())
            <button type="button" disabled aria-disabled="true" class="boton-peligro cursor-not-allowed opacity-50" title="Quite primero la etiqueta de los libros"><x-heroicon-o-lock-closed class="size-4" aria-hidden="true" />Eliminar (en uso)</button>
        @else
        <form method="POST" action="{{ route($catalogo->clave().'.destroy', $registro->getKey()) }}" data-confirmar="¿Eliminar «{{ $catalogo->nombre($registro) }}»?">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton-peligro"><x-heroicon-o-trash class="size-4" aria-hidden="true" />Eliminar</button>
        </form>
        @endif
    </div>
</div>
@endsection
