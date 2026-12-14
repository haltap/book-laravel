{{-- Un libro del carrito, puesto sobre su repisa, con su etiqueta de precio. --}}
@php
    $libro = $linea['libro'];
    $digital = $linea['modalidad'] === 'DIGITAL';
    $maximo = $digital ? 1 : min(99, $libro->existenciasFisicas);
    $autores = $libro->autores->pluck('nombreCompleto')->join(', ');
@endphp
<li class="ejemplar">
    <a href="{{ route('tienda.show', $libro->libroId) }}" class="ejemplar-portada" tabindex="-1" aria-hidden="true"><x-portada :libro="$libro" mini class="w-full" /></a>
    <div class="ejemplar-datos">
        <p class="ejemplar-formato">{{ $digital ? 'Edición digital' : 'Libro impreso' }}</p>
        <p class="ejemplar-titulo"><a href="{{ route('tienda.show', $libro->libroId) }}" class="hover:underline">{{ $libro->titulo }}</a></p>
        @if ($autores !== '')<p class="ejemplar-autor">{{ $autores }}</p>@endif
        <div class="mt-3 flex flex-wrap items-center gap-3">
            @if ($digital)
                <span class="ejemplar-licencia"><x-heroicon-o-key class="size-4" aria-hidden="true" />1 licencia de lectura</span>
            @else
                <form method="POST" action="{{ route('carrito.cambiar', $linea['clave']) }}" class="ejemplar-cantidad">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="cantidad" value="{{ $linea['cantidad'] - 1 }}" class="boton-icono" @disabled($linea['cantidad'] <= 1)>
                        <x-heroicon-o-minus class="size-4" aria-hidden="true" /><span class="sr-only">Quitar una unidad de {{ $libro->titulo }}</span>
                    </button>
                    <span class="min-w-8 text-center font-semibold tabular-nums"><span class="sr-only">Cantidad: </span>{{ $linea['cantidad'] }}</span>
                    <button type="submit" name="cantidad" value="{{ $linea['cantidad'] + 1 }}" class="boton-icono" @disabled($linea['cantidad'] >= $maximo)>
                        <x-heroicon-o-plus class="size-4" aria-hidden="true" /><span class="sr-only">Agregar una unidad de {{ $libro->titulo }}</span>
                    </button>
                </form>
            @endif
            <form method="POST" action="{{ route('carrito.quitar', $linea['clave']) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="ejemplar-quitar"><x-heroicon-o-trash class="size-4" aria-hidden="true" />Quitar<span class="sr-only"> {{ $libro->titulo }} del carrito</span></button>
            </form>
        </div>
    </div>
    <p class="ejemplar-precio">
        <b>L {{ number_format($linea['subtotal'], 2) }}</b>
        @if ($linea['cantidad'] > 1)<span>L {{ number_format($libro->precioVenta, 2) }} c/u</span>@endif
    </p>
</li>
