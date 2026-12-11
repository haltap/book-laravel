@extends('layouts.app')

@section('title', $catalogo->nombre($registro))

@section('content')
    @php $imagen = $catalogo->imagen($registro); $relacionados = $catalogo->relacionados($registro); @endphp
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url($catalogo->clave()) }}" class="hover:underline">{{ $catalogo->titulo() }}</a> /</nav>
    <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $catalogo->nombre($registro) }}</h1>

    <div @class(['mt-4 grid max-w-3xl items-start gap-4', 'sm:grid-cols-[11rem_1fr]' => $imagen])>
        @if ($imagen)
            <div class="mx-auto w-44 sm:mx-0">
                @if ($registro instanceof \App\Models\Libro)
                    <x-portada :libro="$registro" detalle />
                @else
                    <img src="{{ $imagen }}" alt="Retrato de {{ $catalogo->nombre($registro) }}" class="aspect-[3/4] w-full rounded-lg border border-stone-200 object-cover shadow-sm">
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

    @if ($relacionados)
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
        <form method="POST" action="{{ route($catalogo->clave().'.destroy', $registro->getKey()) }}" data-confirmar="¿Eliminar «{{ $catalogo->nombre($registro) }}»?">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton-peligro"><x-heroicon-o-trash class="size-4" aria-hidden="true" />Eliminar</button>
        </form>
    </div>
@endsection
