@extends('layouts.app')

@php
    $titulo = ($registro ? 'Editar ' : 'Agregar ').$catalogo->singular();
    $volver = $registro ? route($catalogo->clave().'.show', $registro->getKey()) : \App\Support\Listado::url($catalogo->clave());
@endphp

@section('title', $titulo)

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url($catalogo->clave()) }}" class="hover:underline">{{ $catalogo->titulo() }}</a> /</nav>
    <h1 class="mt-2 text-2xl font-semibold tracking-tight">{{ $titulo }}</h1>

    <form method="POST" enctype="multipart/form-data" novalidate class="tarjeta mt-4 grid max-w-3xl gap-4 p-5 sm:grid-cols-2"
          action="{{ $registro ? route($catalogo->clave().'.update', $registro->getKey()) : route($catalogo->clave().'.store') }}">
        @csrf
        @if ($registro) @method('PUT') @endif

        @foreach ($catalogo->campos($registro) as $campo)
            @php
                $nombre = $campo['nombre'];
                $tipo = $campo['tipo'];
                $valor = old($nombre, $registro && $tipo !== 'file' ? $catalogo->valor($registro, $nombre) : null);
            @endphp
            <div @class(['sm:col-span-2' => in_array($tipo, ['textarea', 'multiple'], true)]) @isset($campo['solo']) data-solo="{{ $campo['solo'] }}" @endisset>
                <label for="{{ $nombre }}" class="etiqueta">{{ $campo['etiqueta'] }}@if ($campo['requerido'] ?? false) <span class="text-red-700">*</span>@endif</label>
                @if ($tipo === 'select')
                    <select id="{{ $nombre }}" name="{{ $nombre }}" class="campo" @isset($campo['formatos']) data-formatos='@json($campo['formatos'])' @endisset>
                        <option value="">Seleccione…</option>
                        @foreach ($campo['opciones'] as $id => $texto)
                            <option value="{{ $id }}" @selected((string) $valor === (string) $id)>{{ $texto }}</option>
                        @endforeach
                    </select>
                @elseif ($tipo === 'multiple')
                    <select id="{{ $nombre }}" name="{{ $nombre }}[]" class="campo" multiple size="7">
                        @foreach ($campo['opciones'] as $id => $texto)
                            <option value="{{ $id }}" @selected(in_array($id, array_map('intval', (array) $valor), true))>{{ $texto }}</option>
                        @endforeach
                    </select>
                @elseif ($tipo === 'textarea')
                    <textarea id="{{ $nombre }}" name="{{ $nombre }}" rows="3" class="campo">{{ $valor }}</textarea>
                @elseif ($tipo === 'file')
                    <input id="{{ $nombre }}" name="{{ $nombre }}" type="file" accept="{{ $campo['acepta'] ?? 'application/pdf' }}" class="campo">
                @else
                    <input id="{{ $nombre }}" name="{{ $nombre }}" type="{{ $tipo }}" value="{{ $valor }}" class="campo"
                           @if ($tipo === 'number') min="0" step="{{ $campo['paso'] ?? '1' }}" @endif>
                @endif
                @isset($campo['ayuda'])<p class="mt-1 text-xs text-stone-600">{{ $campo['ayuda'] }}</p>@endisset
                @if ($errors->has($nombre) || $errors->has($nombre.'.*'))
                    <p class="mt-1 text-sm text-red-700">{{ $errors->first($nombre) ?: $errors->first($nombre.'.*') }}</p>
                @endif
            </div>
        @endforeach

        <div class="flex gap-2 sm:col-span-2">
            <button type="submit" class="boton-primario">Guardar</button>
            <a href="{{ $volver }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
