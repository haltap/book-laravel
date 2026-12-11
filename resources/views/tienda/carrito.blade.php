@extends('layouts.app')

@section('title', 'Mi carrito')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Mi carrito</h1>
    @error('carrito')<p role="alert" class="mt-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror

    @if ($lineas->isEmpty())
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">
            <p class="font-medium">Su carrito está vacío.</p>
            <a href="{{ \App\Support\Listado::url('tienda') }}" class="mt-2 inline-block text-amber-800 underline">Ver el catálogo</a>
        </div>
    @else
        <ul class="tarjeta mt-6 divide-y divide-stone-100">
            @foreach ($lineas as $linea)
                <li class="flex flex-wrap items-center justify-between gap-3 p-4 text-sm">
                    <div>
                        <p class="font-medium">{{ $linea['libro']->titulo }}</p>
                        <p class="text-stone-500">{{ $linea['modalidad'] === 'DIGITAL' ? 'Digital' : 'Físico' }} · {{ $linea['cantidad'] }} × L {{ number_format($linea['libro']->precioVenta, 2) }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="font-semibold tabular-nums">L {{ number_format($linea['subtotal'], 2) }}</span>
                        <form method="POST" action="{{ route('carrito.quitar', $linea['clave']) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="boton-secundario py-1.5">Quitar</button>
                        </form>
                    </div>
                </li>
            @endforeach
            <li class="flex justify-between p-4 font-semibold"><span>Total sin ISV</span><span class="tabular-nums">L {{ number_format($total, 2) }}</span></li>
        </ul>

        <form method="POST" action="{{ route('carrito.comprar') }}" class="tarjeta mt-4 grid gap-4 p-5" novalidate>
            @csrf
            @if ($hayFisicos)
                <div>
                    <label for="direccionEnvio" class="etiqueta">Dirección de entrega <span class="text-red-700">*</span></label>
                    <input id="direccionEnvio" name="direccionEnvio" maxlength="255" required class="campo" value="{{ old('direccionEnvio', $cliente->direccionEnvio) }}">
                    @error('direccionEnvio')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            @endif
            <p class="text-sm text-stone-600">No se cobra nada ahora: la librería confirma el pedido y luego se factura.</p>
            <div><button type="submit" class="boton-primario">Hacer pedido</button></div>
        </form>
    @endif
@endsection
