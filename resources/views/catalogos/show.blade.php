@extends('layouts.app')

@section('title', $catalogo->nombre($registro))

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url($catalogo->clave()) }}" class="hover:underline">{{ $catalogo->titulo() }}</a> /</nav>
    <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $catalogo->nombre($registro) }}</h1>

    <dl class="tarjeta mt-4 grid max-w-3xl gap-4 p-5 text-sm sm:grid-cols-2">
        @foreach ($catalogo->detalle($registro) as $etiqueta => $valor)
            <div>
                <dt class="text-stone-600">{{ $etiqueta }}</dt>
                <dd class="font-medium">{{ $valor === null || $valor === '' ? '—' : $valor }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route($catalogo->clave().'.edit', $registro->getKey()) }}" class="boton-primario">Editar</a>
        <form method="POST" action="{{ route($catalogo->clave().'.destroy', $registro->getKey()) }}" data-confirmar="¿Eliminar «{{ $catalogo->nombre($registro) }}»?">
            @csrf
            @method('DELETE')
            <button type="submit" class="boton-peligro">Eliminar</button>
        </form>
    </div>
@endsection
