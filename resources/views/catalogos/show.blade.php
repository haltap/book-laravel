@extends('layouts.app')

@section('title', $catalogo->nombre($registro))

@section('content')
@php
    $ficha = \App\Support\FichaCatalogo::de($registro);
    $nombre = $catalogo->nombre($registro);
    $codigo = $ficha->codigo();
    $estado = $ficha->estado();
    $actividad = $ficha->actividad();
    $imagen = $catalogo->imagen($registro);
    $esRespaldo = ! $imagen && ($imagen = $catalogo->imagenRespaldo($registro)) !== null;
    $volver = \App\Support\Listado::url($catalogo->clave());
    // Icono y trato de cada dato según su rótulo; lo que ya está en la cabecera no se repite.
    $iconos = [
        'Correo' => 'envelope', 'Teléfono' => 'phone', 'RTN' => 'identification', 'RTN o identidad' => 'identification',
        'Dirección de envío' => 'map-pin', 'Dirección' => 'map-pin', 'Ciudad' => 'building-office', 'Persona de contacto' => 'user',
        'Categoría' => 'folder', 'Formato' => 'book-open', 'Precio' => 'banknotes', 'Existencias' => 'cube', 'Autores' => 'pencil-square',
        'Editorial' => 'building-library', 'Año de publicación' => 'calendar', 'Páginas' => 'document-text', 'Etiquetas' => 'tag',
        'Saga' => 'rectangle-stack', 'Nacionalidad' => 'globe-americas', 'Nacimiento' => 'calendar', 'Creada' => 'calendar',
        'Sección' => 'map', 'Archivo digital' => 'device-tablet', 'Clasificación' => 'user-group',
    ];
    $enCabecera = ['Nombre', 'Título', 'Razón social', 'Código', 'ISBN', 'Estado', 'Libros', 'Etiqueta'];
    $datos = collect($catalogo->detalle($registro))->except($enCabecera);
    $largos = ['Sinopsis', 'Biografía', 'Descripción', 'Notas comerciales'];
    [$textos, $campos] = $datos->partition(fn ($v, $k) => in_array($k, $largos, true));
@endphp
<div class="catalogo mx-auto max-w-6xl">
    <nav aria-label="Ruta" class="flex items-center gap-2 text-sm text-stone-600">
        <a href="{{ $volver }}" class="accion" aria-label="Volver a {{ mb_strtolower($catalogo->titulo()) }}" title="Volver"><x-heroicon-o-arrow-left class="size-5" aria-hidden="true" /></a>
        <a href="{{ $volver }}" class="font-medium transition-colors duration-200 hover:text-tinta hover:underline">{{ $catalogo->titulo() }}</a>
        <span aria-hidden="true">/</span>
        <span class="truncate text-tinta" aria-current="page">{{ $nombre }}</span>
    </nav>

    <header class="tarjeta mt-3 flex flex-col gap-4 p-5 sm:flex-row sm:items-center">
        @if ($registro instanceof \App\Models\Categoria || $registro instanceof \App\Models\Etiqueta)
            <span class="grid size-16 shrink-0 place-items-center rounded-2xl bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.($registro instanceof \App\Models\Categoria ? 'folder' : 'tag')" class="size-8" aria-hidden="true" /></span>
        @elseif (! $registro instanceof \App\Models\Libro)
            <x-avatar :nombre="$nombre" :src="$catalogo->avatar($registro)" class="size-16 text-xl" />
        @endif
        <div class="min-w-0 flex-1">
            <p class="text-xs font-bold uppercase tracking-widest text-tierra-oscura">{{ $catalogo->singular() }}</p>
            <h1 class="text-balance text-2xl font-semibold tracking-tight sm:text-3xl">{{ $nombre }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-2">
                @if ($codigo)<span class="codigo">{{ $codigo }}</span>@endif
                @if ($estado)<span class="pildora pildora-{{ $estado['tono'] }}">{{ $estado['texto'] }}</span>@endif
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route($catalogo->clave().'.edit', $registro->getKey()) }}" class="boton-primario transition-all duration-200"><x-heroicon-o-pencil-square class="size-4" aria-hidden="true" />Editar</a>
            <form method="POST" action="{{ route($catalogo->clave().'.destroy', $registro->getKey()) }}" data-confirmar="¿Retirar «{{ $nombre }}»? {{ $catalogo->avisoRetiro() }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton-peligro transition-all duration-200"><x-heroicon-o-trash class="size-4" aria-hidden="true" />Eliminar</button>
            </form>
            <details class="menu-acciones relative" data-menu>
                <summary class="accion !border-bosque-300" aria-label="Más acciones" title="Más acciones"><x-heroicon-o-ellipsis-horizontal class="size-5" aria-hidden="true" /></summary>
                <ul class="tarjeta absolute left-0 top-full z-30 mt-2 w-52 p-1.5 sm:left-auto sm:right-0">
                    @foreach ($ficha->acciones() as $accion)
                        <li><a href="{{ $accion['url'] }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium transition-colors duration-200 hover:bg-bosque-100">
                            <x-dynamic-component :component="'heroicon-o-'.$accion['icono']" class="size-4 text-bosque-700" aria-hidden="true" />{{ $accion['texto'] }}</a></li>
                    @endforeach
                </ul>
            </details>
        </div>
    </header>

    <div class="mt-4">
        @include('catalogos._cifras', ['cifras' => $ficha->cifras()])
    </div>

    <div class="mt-4 grid items-start gap-4 lg:grid-cols-[minmax(0,1.85fr)_minmax(0,1fr)]">
        <section class="tarjeta p-5 sm:p-6" aria-labelledby="titulo-datos">
            <h2 id="titulo-datos" class="text-lg font-semibold">Ficha</h2>
            <div @class(['mt-4 grid gap-6', 'sm:grid-cols-[11rem_minmax(0,1fr)]' => $imagen])>
                @if ($imagen)
                    <div class="mx-auto w-44 sm:mx-0">
                        @if ($registro instanceof \App\Models\Libro)
                            <x-portada :libro="$registro" detalle />
                        @else
                            <img src="{{ $imagen }}" alt="Retrato de {{ $nombre }}" width="352" height="469" loading="lazy" decoding="async" class="aspect-[3/4] w-full rounded-xl bg-bosque-100 object-cover shadow-md ring-1 ring-black/10 dark:ring-white/15">
                            @if ($esRespaldo)<p class="mt-1.5 text-center text-xs text-stone-600">Portada de su obra</p>@endif
                        @endif
                    </div>
                @endif
                <div class="min-w-0">
                    <dl class="grid gap-x-6 text-sm sm:grid-cols-2">
                        @foreach ($campos as $rotulo => $valor)
                            @php $vacio = $valor === null || $valor === '' || $valor === '—'; @endphp
                            <div class="flex min-w-0 gap-3 border-b border-stone-100 py-3">
                                <x-dynamic-component :component="'heroicon-o-'.($iconos[$rotulo] ?? 'information-circle')" class="mt-0.5 size-5 shrink-0 text-bosque-500" aria-hidden="true" />
                                <div class="min-w-0 flex-1">
                                    <dt class="text-xs text-stone-600">{{ $rotulo }}</dt>
                                    <dd class="flex flex-wrap items-center gap-1 break-words font-medium">
                                        @if ($vacio)
                                            <span class="text-stone-500">Sin registrar</span>
                                        @elseif ($rotulo === 'Correo')
                                            <a href="mailto:{{ $valor }}" class="min-w-0 break-all text-bosque-800 hover:underline">{{ $valor }}</a>
                                        @elseif ($rotulo === 'Teléfono')
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $valor) }}" class="text-bosque-800 hover:underline">{{ $valor }}</a>
                                        @elseif (in_array($rotulo, ['RTN', 'RTN o identidad'], true))
                                            <span class="codigo">{{ $valor }}</span>
                                        @else
                                            <span class="min-w-0">{{ $valor }}</span>
                                        @endif
                                        @if (! $vacio && in_array($rotulo, ['Correo', 'Teléfono', 'RTN', 'RTN o identidad'], true))
                                            <button type="button" data-copiar="{{ $valor }}" class="accion !size-8" aria-label="Copiar {{ mb_strtolower($rotulo) }}" title="Copiar">
                                                <x-heroicon-o-clipboard class="size-4" aria-hidden="true" />
                                                <span data-copiar-aviso role="status" class="sr-only"></span>
                                            </button>
                                        @endif
                                    </dd>
                                </div>
                            </div>
                        @endforeach
                    </dl>
                    @foreach ($textos as $rotulo => $valor)
                        <div class="mt-4">
                            <h3 class="text-xs text-stone-600">{{ $rotulo }}</h3>
                            <p class="mt-1 max-w-prose text-sm leading-relaxed">{{ $valor ?: 'Sin registrar' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        @if ($registro instanceof \App\Models\Etiqueta)
            @php $libros = $registro->libros()->orderBy('titulo')->get(); @endphp
            <section class="tarjeta p-5" aria-labelledby="titulo-relacionados">
                <h2 id="titulo-relacionados" class="flex items-center gap-2 text-lg font-semibold">
                    Libros con esta etiqueta <span class="insignia border border-bosque-300 bg-bosque-100 text-bosque-800">{{ $libros->count() }}</span>
                </h2>
                @if ($libros->isEmpty())
                    <p class="mt-3 text-sm text-stone-600">Ningún libro tiene esta etiqueta todavía.</p>
                @else
                    <ul class="mt-2 divide-y divide-stone-100 text-sm">
                        @foreach ($libros as $libro)
                            <li class="flex items-center justify-between gap-2 py-2">
                                <a href="{{ route('libros.show', $libro->libroId) }}" class="min-w-0 font-medium text-bosque-800 hover:underline">{{ $libro->titulo }}</a>
                                <span class="flex shrink-0 items-center gap-1">
                                    <a href="{{ route('libros.edit', $libro->libroId) }}" class="accion" aria-label="Editar {{ $libro->titulo }}" title="Editar libro"><x-heroicon-o-pencil-square class="size-4" aria-hidden="true" /></a>
                                    <form method="POST" action="{{ route('etiquetas.libros.quitar', [$registro->getKey(), $libro->libroId]) }}" data-confirmar="¿Quitar «{{ $registro->nombre }}» de «{{ $libro->titulo }}»?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="accion accion-peligro" aria-label="Quitar de {{ $libro->titulo }}" title="Quitar etiqueta"><x-heroicon-o-x-mark class="size-4" aria-hidden="true" /></button>
                                    </form>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @elseif ($actividad)
            <section class="tarjeta p-5" aria-labelledby="titulo-actividad">
                <h2 id="titulo-actividad" class="text-lg font-semibold">{{ $actividad['titulo'] }}</h2>
                @if (! $actividad['items'])
                    <div class="mt-4 grid justify-items-center gap-2 rounded-xl border border-dashed border-bosque-300 px-4 py-8 text-center">
                        <span class="grid size-12 place-items-center rounded-full bg-bosque-100 text-bosque-700"><x-dynamic-component :component="'heroicon-o-'.$actividad['icono']" class="size-6" aria-hidden="true" /></span>
                        <p class="text-sm text-stone-600">{{ $actividad['vacio'] }}</p>
                    </div>
                @else
                    <ol class="mt-3 border-l-2 border-bosque-200 pl-4">
                        @foreach ($actividad['items'] as $item)
                            <li class="relative pb-1">
                                <span class="absolute -left-[1.3rem] top-4 size-2 rounded-full bg-bosque-500" aria-hidden="true"></span>
                                <a href="{{ $item['url'] }}" class="fila block rounded-lg px-2 py-2">
                                    <span class="flex items-start justify-between gap-3">
                                        <span @class(['min-w-0 text-sm font-semibold', 'font-mono' => $item['codigo'] ?? false])>{{ $item['texto'] }}</span>
                                        <span class="shrink-0 text-sm font-semibold tabular-nums">{{ $item['monto'] ?? '' }}</span>
                                    </span>
                                    <span class="mt-1 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
                                        <span>{{ collect([$item['detalle'] ?? null, isset($item['fecha']) ? \Illuminate\Support\Carbon::parse($item['fecha'])->format('d/m/Y') : null])->filter()->join(' · ') }}</span>
                                        @isset($item['estado'])<span class="pildora pildora-{{ $item['estado']['tono'] }}">{{ $item['estado']['texto'] }}</span>@endisset
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                    @if ($actividad['todos'])
                        <a href="{{ $actividad['todos']['url'] }}" class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-bosque-800 hover:underline">{{ $actividad['todos']['texto'] }}<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></a>
                    @endif
                @endif
            </section>
        @endif
    </div>
</div>
@endsection
