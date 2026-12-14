@extends('layouts.app')

@section('title', 'Mi carrito')

@section('content')
    @php $unidades = collect($lineas)->sum('cantidad'); @endphp
    <header class="carrito-cabeza">
        <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight"><x-heroicon-o-shopping-bag class="size-7" aria-hidden="true" />Mi carrito</h1>
        @if ($unidades > 0)<p>{{ $unidades }} {{ $unidades === 1 ? 'libro' : 'libros' }} en su bolsa</p>@endif
    </header>
    @error('carrito')<x-aviso tipo="error" class="mt-3">{{ $message }}</x-aviso>@enderror
    @error('cantidad')<x-aviso tipo="error" class="mt-3">{{ $message }}</x-aviso>@enderror

    <div data-pagina-carrito>
    @if ($lineas->isEmpty())
        <div class="carrito-vacio">
            <span class="bolsa-asas" aria-hidden="true"></span>
            <div class="bolsa">
                <p class="bolsa-marca" aria-hidden="true">B.O.O.K.</p>
                <p class="font-medium">Su carrito está vacío.</p>
                <a href="{{ \App\Support\Listado::url('tienda') }}" class="boton-primario"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />Explorar el catálogo</a>
            </div>
        </div>
    @else
        <div class="mt-6 grid items-start gap-8 lg:grid-cols-[minmax(0,1fr)_23rem]">
            <ul class="grid gap-5">
                @foreach ($lineas as $linea)
                    @include('tienda._ejemplar')
                @endforeach
            </ul>

            <form id="finalizar" method="POST" action="{{ route('carrito.comprar') }}" class="scroll-mt-28" novalidate>
                @csrf
                <span class="bolsa-asas" aria-hidden="true"></span>
                <div class="bolsa">
                    <p class="bolsa-marca" aria-hidden="true">B.O.O.K.</p>
                    <div class="boleta">
                        <p class="boleta-titulo">Su pedido</p>
                        <ul class="boleta-lineas">
                            @foreach ($lineas as $linea)
                                <li><span>{{ $linea['cantidad'] }} × {{ $linea['libro']->titulo }}</span><b>L {{ number_format($linea['subtotal'], 2) }}</b></li>
                            @endforeach
                        </ul>
                        <p class="boleta-total"><span>Total sin ISV</span><b>L {{ number_format($total, 2) }}</b></p>
                    </div>
                    @if ($hayFisicos)
                        <div>
                            <label for="direccionEnvio" class="etiqueta">Dirección de entrega <span class="text-red-700">*</span></label>
                            <input id="direccionEnvio" name="direccionEnvio" maxlength="255" required autocomplete="street-address" class="campo" value="{{ old('direccionEnvio', $cliente->direccionEnvio) }}">
                            @error('direccionEnvio')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                    @endif
                    <p class="bolsa-nota">No se cobra nada ahora: la librería confirma el pedido y luego se factura.</p>
                    <button type="submit" class="boton-primario w-full justify-center"><x-heroicon-o-check-circle class="size-5" aria-hidden="true" />Hacer pedido</button>
                </div>
            </form>
        </div>
    @endif
    </div>
@endsection
