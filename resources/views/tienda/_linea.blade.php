{{-- Una línea del carrito con cantidad y eliminar. $ajax: dentro del panel lateral. --}}
@php
    $libro = $linea['libro'];
    $digital = $linea['modalidad'] === 'DIGITAL';
    $maximo = $digital ? 1 : min(99, $libro->existenciasFisicas);
@endphp
<li class="flex gap-3 p-4 text-sm">
    <x-portada :libro="$libro" mini class="w-12 shrink-0 self-start" />
    <div class="min-w-0 flex-1">
        <p class="font-medium leading-snug"><a href="{{ route('tienda.show', $libro->libroId) }}" class="hover:underline">{{ $libro->titulo }}</a></p>
        <p class="text-stone-600">{{ $digital ? 'Digital' : 'Físico' }} · L {{ number_format($libro->precioVenta, 2) }}</p>
        <div class="mt-2 flex flex-wrap items-center justify-between gap-2">
            @if ($digital)
                <span class="insignia border border-tierra bg-white text-tierra-oscura">Edición digital · 1 licencia</span>
            @else
            <form method="POST" action="{{ route('carrito.cambiar', $linea['clave']) }}" class="flex items-center rounded-lg border border-stone-300 bg-white" @if ($ajax) data-carrito @endif>
                @csrf
                @method('PATCH')
                <button type="submit" name="cantidad" value="{{ $linea['cantidad'] - 1 }}" class="boton-icono" @disabled($linea['cantidad'] <= 1)>
                    <x-heroicon-o-minus class="size-4" aria-hidden="true" /><span class="sr-only">Quitar una unidad de {{ $libro->titulo }}</span>
                </button>
                <span class="min-w-8 text-center font-semibold tabular-nums text-stone-900"><span class="sr-only">Cantidad: </span>{{ $linea['cantidad'] }}</span>
                <button type="submit" name="cantidad" value="{{ $linea['cantidad'] + 1 }}" class="boton-icono" @disabled($linea['cantidad'] >= $maximo)>
                    <x-heroicon-o-plus class="size-4" aria-hidden="true" /><span class="sr-only">Agregar una unidad de {{ $libro->titulo }}</span>
                </button>
            </form>
            @endif
            <span class="font-semibold tabular-nums text-tierra-oscura">L {{ number_format($linea['subtotal'], 2) }}</span>
            <form method="POST" action="{{ route('carrito.quitar', $linea['clave']) }}" @if ($ajax) data-carrito @endif>
                @csrf
                @method('DELETE')
                <button type="submit" class="boton-icono hover:text-red-700">
                    <x-heroicon-o-trash class="size-5" aria-hidden="true" /><span class="sr-only">Eliminar {{ $libro->titulo }} del carrito</span>
                </button>
            </form>
        </div>
    </div>
</li>
