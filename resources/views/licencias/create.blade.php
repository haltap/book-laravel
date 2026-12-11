@extends('layouts.app')

@section('title', 'Nueva licencia')

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('licencias') }}" class="hover:underline">Licencias de lectura</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">Otorgar licencia de lectura</h1>
    <p class="mt-1 max-w-2xl text-sm text-stone-600">
        Las licencias se crean solas al registrar el pago de una factura. Aquí aparecen las compras digitales
        pagadas cuyo cliente no tiene licencia activa (por ejemplo, porque se eliminó).
    </p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($compras->isEmpty())
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">
            <p class="font-medium">Todas las compras digitales pagadas ya tienen su licencia activa.</p>
            <p class="mt-1 text-sm">Para dar acceso a otro libro, registre una orden y pague su factura.</p>
        </div>
    @else
        <form method="POST" action="{{ route('licencias.store') }}" class="tarjeta mt-6 grid gap-4 p-5" novalidate>
            @csrf
            <div>
                <label for="compra" class="etiqueta">Compra pagada <span class="text-red-700">*</span></label>
                <select id="compra" name="compra" required class="campo">
                    <option value="">Seleccione…</option>
                    @foreach ($compras as $linea)
                        @php $valor = $linea->facturaId.'-'.$linea->libroId; @endphp
                        <option value="{{ $valor }}" @selected(old('compra') === $valor)>
                            {{ $linea->factura->numeroFactura }} — {{ $linea->factura->orden->cliente->nombreCompleto }} — {{ $linea->tituloLibro }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="boton-primario">Otorgar licencia</button>
                <a href="{{ \App\Support\Listado::url('licencias') }}" class="boton-secundario">Cancelar</a>
            </div>
        </form>
    @endif
@endsection
