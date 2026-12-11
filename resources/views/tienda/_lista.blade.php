@if ($libros->isEmpty())
    <div class="tarjeta px-4 py-10 text-center text-stone-600">
        <p class="font-medium">No se encontraron libros con esos criterios.</p>
        <p class="mt-1 text-sm">Cambie la búsqueda o use «Limpiar» para ver todos.</p>
    </div>
@else
    <ul class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($libros as $libro)
            <li class="tarjeta flex flex-col p-3 transition-shadow duration-200 hover:shadow-md sm:p-4">
                <x-portada :libro="$libro" class="mb-3" />
                <p class="text-xs uppercase tracking-wide text-stone-600">{{ $libro->categoria->nombre }}</p>
                <h2 class="mt-1 text-lg font-semibold leading-snug">{{ $libro->titulo }}</h2>
                <p class="text-sm text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
                <p class="mt-2 text-xs text-stone-600">{{ $libro->formato->nombre }} · {{ $libro->textoExistencias }}</p>
                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-4">
                    <span class="font-semibold tabular-nums">L {{ number_format($libro->precioVenta, 2) }}</span>
                    <a href="{{ route('tienda.show', $libro->libroId) }}" class="boton-secundario py-1.5">Ver libro<span class="sr-only"> {{ $libro->titulo }}</span></a>
                </div>
            </li>
        @endforeach
    </ul>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p>{{ $libros->total() }} {{ $libros->total() === 1 ? 'libro' : 'libros' }} en total</p>
    {{ $libros->onEachSide(1)->links() }}
</div>
