@extends('layouts.app')

@section('title', 'Mi carrito')

@section('content')
    <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight"><x-heroicon-o-shopping-bag class="size-7" aria-hidden="true" />Mi carrito</h1>
    @error('carrito')<p role="alert" class="mt-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror
    @error('cantidad')<p role="alert" class="mt-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $message }}</p>@enderror

    <div data-pagina-carrito>
    @if ($lineas->isEmpty())
        <div class="tarjeta mt-6 grid justify-items-center gap-3 px-4 py-12 text-center">
            <span class="grid size-20 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-shopping-bag class="size-10" aria-hidden="true" /></span>
            <p class="font-medium">Su carrito está vacío.</p>
            <a href="{{ \App\Support\Listado::url('tienda') }}" class="boton-primario"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />Explorar el catálogo</a>
        </div>
    @else
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
            <ul class="tarjeta divide-y divide-stone-100">
                @foreach ($lineas as $linea)
                    @include('tienda._linea', ['ajax' => false])
                @endforeach
            </ul>

            <form id="finalizar" method="POST" action="{{ route('carrito.comprar') }}" class="tarjeta grid scroll-mt-28 gap-4 p-5" novalidate>
                @csrf
                <p class="flex justify-between text-lg font-semibold"><span>Total sin ISV</span><span class="tabular-nums">L {{ number_format($total, 2) }}</span></p>
                @if ($hayFisicos)
                    <div>
                        <label for="direccionEnvio" class="etiqueta">Dirección de entrega <span class="text-red-700">*</span></label>
                        <input id="direccionEnvio" name="direccionEnvio" maxlength="255" required autocomplete="street-address" class="campo" value="{{ old('direccionEnvio', $cliente->direccionEnvio) }}">
                        @error('direccionEnvio')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                @endif
                <p class="text-sm text-stone-600">No se cobra nada ahora: la librería confirma el pedido y luego se factura.</p>
                <button type="submit" class="boton-primario"><x-heroicon-o-check-circle class="size-5" aria-hidden="true" />Hacer pedido</button>
            </form>
        </div>
    @endif
    </div>
@endsection
