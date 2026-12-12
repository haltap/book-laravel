@props(['paginador', 'singular' => 'resultado', 'plural' => 'resultados'])
{{-- Pie de listado: «Mostrando X a Y de Z», con los números destacados, y la paginación a la derecha.
     El párrafo data-total lo lee el listado dinámico para anunciar los resultados. --}}
<div class="mt-4 flex flex-col items-center gap-3 text-sm text-stone-600 sm:flex-row sm:justify-between">
    <p data-total class="text-center sm:text-left">
        @if ($paginador->total() === 0)
            Sin {{ $plural }}
        @else
            Mostrando <strong class="font-semibold text-tinta">{{ $paginador->firstItem() }}</strong> a <strong class="font-semibold text-tinta">{{ $paginador->lastItem() }}</strong>
            de <strong class="font-semibold text-tinta">{{ $paginador->total() }}</strong> {{ $paginador->total() === 1 ? $singular : $plural }}
        @endif
    </p>
    {{ $paginador->onEachSide(1)->links() }}
</div>
