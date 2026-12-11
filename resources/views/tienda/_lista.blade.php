@php
    $usuario = auth()->user();
    $comprador = $usuario && ! $usuario->esAdmin() && $usuario->hasVerifiedEmail();
@endphp
@if ($libros->isEmpty())
    <div class="tarjeta grid justify-items-center gap-2 px-4 py-12 text-center text-stone-600">
        <span class="grid size-16 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-magnifying-glass class="size-8" aria-hidden="true" /></span>
        <p class="font-medium">No se encontraron libros con esos criterios.</p>
        <p class="text-sm">Cambie la búsqueda o use «Limpiar» para ver todos.</p>
    </div>
@else
    <ul class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($libros as $libro)
            @php
                $hayFisico = $libro->formato->permiteFisico && $libro->existenciasFisicas > 0;
                $digital = $libro->formato->permiteDigital;
                // Solo se agrega directo si hay una única forma de comprarlo.
                $rapida = $hayFisico && ! $digital ? 'FISICA' : (! $hayFisico && $digital ? 'DIGITAL' : null);
            @endphp
            <li class="group tarjeta flex flex-col p-3 transition duration-200 hover:-translate-y-1 hover:border-bosque-300 hover:shadow-lg sm:p-4">
                <div class="relative mb-3">
                    <a href="{{ route('tienda.show', $libro->libroId) }}" tabindex="-1" aria-hidden="true" class="block"><x-portada :libro="$libro" /></a>
                    <div class="pointer-events-none absolute inset-x-2 top-2 flex flex-wrap justify-end gap-1">
                        @if (in_array($libro->libroId, $nuevos, true))
                            <span class="insignia bg-tierra-oscura text-white"><x-heroicon-o-sparkles class="size-3" aria-hidden="true" />Nuevo</span>
                        @endif
                        @if ($hayFisico)
                            <span class="insignia bg-bosque-100 text-bosque-700">Disponible</span>
                        @elseif ($digital)
                            <span class="insignia border border-bosque-500 bg-white text-bosque-800">Digital</span>
                        @else
                            <span class="insignia bg-stone-200 text-stone-800">Agotado</span>
                        @endif
                    </div>
                </div>
                <p class="text-xs uppercase tracking-wide text-stone-600">{{ $libro->categoria->nombre }}</p>
                <h2 class="mt-1 text-lg font-semibold leading-snug"><a href="{{ route('tienda.show', $libro->libroId) }}" class="hover:underline">{{ $libro->titulo }}</a></h2>
                <p class="text-sm text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
                <p class="mt-2 text-xs text-stone-600">{{ $libro->formato->nombre }} · {{ $libro->textoExistencias }}</p>
                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-4">
                    <span class="text-lg font-semibold tabular-nums text-tierra-oscura">L {{ number_format($libro->precioVenta, 2) }}</span>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('tienda.show', $libro->libroId) }}" class="boton-icono border border-stone-300" title="Ver libro">
                            <x-heroicon-o-eye class="size-5" aria-hidden="true" /><span class="sr-only">Ver libro {{ $libro->titulo }}</span>
                        </a>
                        @if ($rapida && ! $usuario?->esAdmin())
                            <form method="POST" action="{{ route('carrito.agregar') }}" @if ($comprador) data-carrito @endif>
                                @csrf
                                <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                                <input type="hidden" name="modalidad" value="{{ $rapida }}">
                                <button type="submit" class="boton-primario size-10 p-0" title="Agregar al carrito">
                                    <x-heroicon-o-shopping-bag class="size-5" aria-hidden="true" /><span class="sr-only">Agregar {{ $libro->titulo }} al carrito</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endif

<div class="mt-4 flex flex-col gap-3 text-sm text-stone-600 sm:flex-row sm:items-center sm:justify-between">
    <p>{{ $libros->total() }} {{ $libros->total() === 1 ? 'libro' : 'libros' }} en total</p>
    {{ $libros->onEachSide(1)->links() }}
</div>
