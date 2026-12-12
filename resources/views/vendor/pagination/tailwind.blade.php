@if ($paginator->hasPages())
    {{-- Paginación accesible: página actual con aria-current, flechas deshabilitadas con aria-disabled. --}}
    <nav role="navigation" aria-label="Paginación" class="paginacion">
        {{-- Móvil: anterior / «Página X de Y» / siguiente --}}
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="pagina-boton" aria-disabled="true"><x-heroicon-m-chevron-left class="size-4" aria-hidden="true" />Anterior</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagina-boton"><x-heroicon-m-chevron-left class="size-4" aria-hidden="true" />Anterior</a>
            @endif
            <span class="text-sm text-stone-600">Página <strong class="font-semibold text-tinta">{{ $paginator->currentPage() }}</strong> de <strong class="font-semibold text-tinta">{{ $paginator->lastPage() }}</strong></span>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagina-boton">Siguiente<x-heroicon-m-chevron-right class="size-4" aria-hidden="true" /></a>
            @else
                <span class="pagina-boton" aria-disabled="true">Siguiente<x-heroicon-m-chevron-right class="size-4" aria-hidden="true" /></span>
            @endif
        </div>

        {{-- Escritorio y tableta: anterior, números, siguiente --}}
        <ul class="hidden items-center gap-1.5 sm:flex">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="pagina-boton pagina-flecha" aria-disabled="true" aria-label="Página anterior"><x-heroicon-m-chevron-left class="size-5" aria-hidden="true" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="pagina-boton pagina-flecha" aria-label="Página anterior"><x-heroicon-m-chevron-left class="size-5" aria-hidden="true" /></a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="pagina-puntos" aria-hidden="true">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="pagina-boton pagina-activa" aria-current="page" aria-label="Página {{ $page }}, página actual">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="pagina-boton" aria-label="Ir a la página {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="pagina-boton pagina-flecha" aria-label="Página siguiente"><x-heroicon-m-chevron-right class="size-5" aria-hidden="true" /></a>
                @else
                    <span class="pagina-boton pagina-flecha" aria-disabled="true" aria-label="Página siguiente"><x-heroicon-m-chevron-right class="size-5" aria-hidden="true" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
