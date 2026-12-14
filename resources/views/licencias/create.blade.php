@extends('layouts.app')

@section('title', 'Nueva licencia')

@section('content')
<div class="catalogo mx-auto max-w-6xl">
    <x-form-cabecera :volver="\App\Support\Listado::url('licencias')" rotulo="Licencias de lectura" :titulo="'Otorgar licencia de lectura'" icono="key">
        Vuelva a dar acceso a una compra digital pagada.
    </x-form-cabecera>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-aviso>
    @endif

    @if ($compras->isEmpty())
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">
            <p class="font-medium">Todas las compras digitales pagadas ya tienen su licencia activa.</p>
            <p class="mt-1 text-sm">Para dar acceso a otro libro, registre una orden y pague su factura.</p>
        </div>
    @else
        <form method="POST" action="{{ route('licencias.store') }}" class="mt-5 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]" novalidate>
        @csrf

        <div class="grid min-w-0 gap-4">
            <x-form-seccion numero="1" titulo="Compra pagada" ayuda="La licencia da acceso a ese libro a ese cliente.">
                <div class="sm:col-span-2">
                        <label for="compra" class="etiqueta">Compra pagada <span class="text-red-700">*</span></label>
                        <select id="compra" data-buscable="Buscar factura, cliente o libro…" name="compra" required class="campo">
                            <option value="">Seleccione…</option>
                            @foreach ($compras as $linea)
                                @php $valor = $linea->facturaId.'-'.$linea->libroId; @endphp
                                <option value="{{ $valor }}" @selected(old('compra') === $valor)>
                                    {{ $linea->factura->numeroFactura }} — {{ $linea->factura->orden->cliente->nombreCompleto }} — {{ $linea->tituloLibro }}
                                </option>
                            @endforeach
                        </select>
                    </div>
            </x-form-seccion>
        </div>

        <x-separador titulo="Cómo funciona" icono="key" :consejos="[
            'Las licencias se crean solas al pagar una factura.',
            'Aquí solo salen las compras pagadas sin licencia activa.',
        ]">
            <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />Otorgar licencia</button>
            <a href="{{ \App\Support\Listado::url('licencias') }}" class="boton-secundario w-full">Cancelar</a>
        </x-separador>
    </form>
    @endif
</div>
@endsection
