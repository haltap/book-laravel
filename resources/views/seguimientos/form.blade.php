@extends('layouts.app')

@php $editando = $seguimiento->exists; $tipoActual = old('tipo', $seguimiento->tipo?->codigo ?? 'FAVORITO'); @endphp

@section('title', $editando ? "Editar {$seguimiento->codigoSolicitud}" : 'Nueva solicitud')

@section('content')
<div class="catalogo mx-auto max-w-6xl">
    <x-form-cabecera :volver="\App\Support\Listado::url('seguimientos')" rotulo="Favoritos y lista de deseados" :titulo="$editando ? 'Editar solicitud '.$seguimiento->codigoSolicitud : 'Nueva solicitud'" icono="heart">
        Guarde un libro como favorito o anote al cliente en la lista de deseados.
    </x-form-cabecera>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-aviso>
    @endif

    <form method="POST" action="{{ $editando ? route('seguimientos.update', $seguimiento->seguimientoLibroId) : route('seguimientos.store') }}"
          class="mt-5 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif

        <div class="grid min-w-0 gap-4">
            <x-form-seccion numero="1" titulo="Cliente y libro" ayuda="Para quién es y qué libro le interesa.">
                @if ($editando)
                    <div><p class="etiqueta">Cliente</p><p class="font-medium">{{ $seguimiento->cliente->nombreCompleto }}</p></div>
                    <div><p class="etiqueta">Libro</p><p class="font-medium">{{ $seguimiento->libro->titulo }} <span class="text-xs text-stone-500">({{ $seguimiento->libro->textoExistencias }})</span></p></div>
                @else
                    <div>
                        <label for="clienteId" class="etiqueta">Cliente <span class="text-red-700">*</span></label>
                        <select id="clienteId" data-buscable="Buscar cliente…" name="clienteId" required class="campo">
                            <option value="">Seleccione…</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->clienteId }}" @selected((string) old('clienteId') === (string) $cliente->clienteId)>{{ $cliente->nombreCompleto }} ({{ $cliente->codigo }})</option>
                            @endforeach
                        </select>
                        @error('clienteId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="libroId" class="etiqueta">Libro <span class="text-red-700">*</span></label>
                        <select id="libroId" data-buscable="Buscar libro…" name="libroId" required class="campo">
                            <option value="">Seleccione…</option>
                            @foreach ($libros as $libro)
                                <option value="{{ $libro->libroId }}" @selected((string) old('libroId') === (string) $libro->libroId)>
                                    {{ $libro->titulo }} — {{ $libro->textoExistencias }}
                                </option>
                            @endforeach
                        </select>
                        @error('libroId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endif
            </x-form-seccion>
            <x-form-seccion numero="2" titulo="Tipo de solicitud" ayuda="La lista de deseados solo aplica a impresos agotados.">
                <fieldset class="sm:col-span-2">
                    <legend class="etiqueta">Tipo de solicitud <span class="text-red-700">*</span></legend>
                    <div class="mt-1 flex flex-wrap gap-3">
                        @foreach (['FAVORITO' => 'Favorito', 'EN_ESPERA' => 'Lista de deseados (avisar por correo)'] as $codigo => $texto)
                            <label class="flex cursor-pointer items-center gap-2 rounded-md border border-stone-300 px-3 py-2 text-sm has-checked:border-bosque-600 has-checked:bg-bosque-50">
                                <input type="radio" name="tipo" value="{{ $codigo }}" @checked($tipoActual === $codigo) class="accent-bosque-700">
                                {{ $texto }}
                            </label>
                        @endforeach
                    </div>
                    @error('tipo')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </fieldset>
            </x-form-seccion>
        </div>

        <aside class="tarjeta p-5 text-sm lg:sticky lg:top-24" aria-labelledby="t-lateral">
            <h2 id="t-lateral" class="flex items-center gap-2 font-semibold"><x-heroicon-o-light-bulb class="size-5 text-bosque-600" aria-hidden="true" />Cómo funciona</h2>
            <ul class="mt-3 space-y-2 text-stone-600">
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>Favorito guarda cualquier libro.</span></li>
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>La lista de deseados es para libros impresos agotados.</span></li>
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>El aviso llega por correo al confirmar una reposición.</span></li>
            </ul>
            <div class="mt-4 grid gap-2">
                <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />{{ $editando ? 'Guardar cambios' : 'Guardar solicitud' }}</button>
                <a href="{{ $editando ? route('seguimientos.show', $seguimiento->seguimientoLibroId) : \App\Support\Listado::url('seguimientos') }}" class="boton-secundario w-full">Cancelar</a>
            </div>
        </aside>
    </form>
</div>
@endsection
