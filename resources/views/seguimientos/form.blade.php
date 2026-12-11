@extends('layouts.app')

@php $editando = $seguimiento->exists; $tipoActual = old('tipo', $seguimiento->tipo?->codigo ?? 'FAVORITO'); @endphp

@section('title', $editando ? "Editar {$seguimiento->codigoSolicitud}" : 'Nueva solicitud')

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ route('seguimientos.index') }}" class="hover:underline">Favoritos y lista de espera</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">{{ $editando ? "Editar solicitud {$seguimiento->codigoSolicitud}" : 'Nueva solicitud' }}</h1>
    <p class="mt-1 max-w-2xl text-sm text-stone-600">
        Favorito guarda cualquier libro. La lista de espera es para libros físicos agotados: el cliente recibe
        un correo cuando se confirma una reposición.
    </p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ $editando ? route('seguimientos.update', $seguimiento->seguimientoLibroId) : route('seguimientos.store') }}"
          class="tarjeta mt-6 grid gap-4 p-5 sm:grid-cols-2" novalidate>
        @csrf
        @if ($editando)
            @method('PUT')
            <div><p class="etiqueta">Cliente</p><p class="font-medium">{{ $seguimiento->cliente->nombreCompleto }}</p></div>
            <div><p class="etiqueta">Libro</p><p class="font-medium">{{ $seguimiento->libro->titulo }} <span class="text-xs text-stone-500">({{ $seguimiento->libro->existenciasFisicas }} en existencia)</span></p></div>
        @else
            <div>
                <label for="clienteId" class="etiqueta">Cliente <span class="text-red-700">*</span></label>
                <select id="clienteId" name="clienteId" required class="campo">
                    <option value="">Seleccione…</option>
                    @foreach ($clientes as $cliente)
                        <option value="{{ $cliente->clienteId }}" @selected((string) old('clienteId') === (string) $cliente->clienteId)>{{ $cliente->nombreCompleto }} ({{ $cliente->codigo }})</option>
                    @endforeach
                </select>
                @error('clienteId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="libroId" class="etiqueta">Libro <span class="text-red-700">*</span></label>
                <select id="libroId" name="libroId" required class="campo">
                    <option value="">Seleccione…</option>
                    @foreach ($libros as $libro)
                        <option value="{{ $libro->libroId }}" @selected((string) old('libroId') === (string) $libro->libroId)>
                            {{ $libro->titulo }} — {{ $libro->formato->permiteFisico ? ($libro->existenciasFisicas > 0 ? $libro->existenciasFisicas.' en existencia' : 'agotado') : 'solo digital' }}
                        </option>
                    @endforeach
                </select>
                @error('libroId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
        @endif

        <fieldset class="sm:col-span-2">
            <legend class="etiqueta">Tipo de solicitud <span class="text-red-700">*</span></legend>
            <div class="mt-1 flex flex-wrap gap-3">
                @foreach (['FAVORITO' => 'Favorito', 'EN_ESPERA' => 'Lista de espera (avisar por correo)'] as $codigo => $texto)
                    <label class="flex cursor-pointer items-center gap-2 rounded-md border border-stone-300 px-3 py-2 text-sm has-checked:border-amber-600 has-checked:bg-amber-50">
                        <input type="radio" name="tipo" value="{{ $codigo }}" @checked($tipoActual === $codigo) class="accent-amber-700">
                        {{ $texto }}
                    </label>
                @endforeach
            </div>
            @error('tipo')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </fieldset>

        <div class="flex flex-wrap gap-2 sm:col-span-2">
            <button type="submit" class="boton-primario">{{ $editando ? 'Guardar cambios' : 'Guardar solicitud' }}</button>
            <a href="{{ $editando ? route('seguimientos.show', $seguimiento->seguimientoLibroId) : route('seguimientos.index') }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
