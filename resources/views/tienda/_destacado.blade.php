{{-- «Encuentre su próxima lectura»: datos reales. $destacado es la lectura en curso del cliente
     (con $licencia) o, si no hay, la última obra agregada; $novedades, otras obras recientes. --}}
<section aria-labelledby="titulo-destacado" data-destacado class="tarjeta grid overflow-hidden rounded-2xl lg:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)]">
    {{-- Portada a toda la altura y, a su lado, todo lo que ayuda a decidir: sin huecos. --}}
    <div class="flex flex-col items-center gap-6 p-5 sm:flex-row sm:items-stretch sm:gap-8 sm:p-7">
        @if ($destacado)
            <a href="{{ route('tienda.show', $destacado->libroId) }}" tabindex="-1" aria-hidden="true"
               class="portada-ambiente group grid shrink-0 place-items-center rounded-2xl p-4 sm:p-5"
               @if ($color = \App\Support\ColorPortada::de($destacado)) style="--ambiente: {{ $color }}" @endif>
                <x-portada :libro="$destacado" detalle class="w-44 shadow-xl sm:w-48 xl:w-64" />
            </a>
        @endif

        <div class="flex w-full min-w-0 flex-col">
            <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-tierra-oscura">
                <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $licencia ? 'Continúe donde quedó' : 'Recién llegado' }}
            </p>
            <h1 id="titulo-destacado" class="mt-2 text-balance text-2xl font-semibold leading-tight sm:text-3xl">Encuentre su próxima lectura</h1>

            @if ($destacado)
                <div class="mt-4 border-t border-bosque-200 pt-4">
                    <h2 class="text-balance text-xl font-semibold leading-snug sm:text-2xl">{{ $destacado->titulo }}</h2>
                    <p class="mt-1 text-sm text-stone-600">{{ $destacado->autores->pluck('nombreCompleto')->join(', ') }}</p>
                    <ul class="mt-3 flex flex-wrap gap-2 text-xs font-semibold" aria-label="Categoría y formato">
                        <li class="insignia border border-bosque-300 bg-bosque-100 text-bosque-900"><x-heroicon-o-tag class="size-3.5" aria-hidden="true" />{{ $destacado->categoria->nombre }}</li>
                        <li class="insignia border border-bosque-300 bg-white text-bosque-900">
                            <x-dynamic-component :component="$destacado->formato->permiteFisico ? 'heroicon-o-book-open' : 'heroicon-o-device-tablet'" class="size-3.5" aria-hidden="true" />{{ $destacado->formato->nombre }}
                        </li>
                    </ul>
                    @if ($destacado->sinopsis)
                        <p class="mt-3 line-clamp-3 max-w-prose text-sm leading-relaxed text-stone-700">{{ $destacado->sinopsis }}</p>
                    @endif
                </div>

                @php
                    $datos = array_filter(['Editorial' => $destacado->editorial, 'Año' => $destacado->anioPublicacion, 'Páginas' => $destacado->paginas]);
                @endphp
                @if ($datos)
                    <dl class="mt-4 flex flex-wrap gap-2 text-sm">
                        @foreach ($datos as $nombre => $valor)
                            <div class="min-w-24 rounded-xl border border-bosque-200 px-3 py-2">
                                <dt class="text-xs text-stone-600">{{ $nombre }}</dt>
                                <dd class="font-semibold">{{ $valor }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                <div class="mt-auto pt-5">
                    @if ($licencia)
                        <p class="mb-1.5 text-xs font-semibold text-stone-600">Su avance</p>
                        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="max-w-md" />
                    @else
                        <p class="flex flex-wrap items-baseline gap-x-3">
                            <span class="text-3xl font-bold tabular-nums text-tierra-oscura">L {{ number_format($destacado->precioVenta, 2) }}</span>
                            <span class="text-sm font-semibold">{{ $destacado->formato->permiteFisico && $destacado->existenciasFisicas > 0 ? $destacado->existenciasFisicas.' en existencia' : 'Disponible en digital' }}</span>
                        </p>
                    @endif
                    <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                        @if ($licencia)
                            <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario justify-center py-3">
                                <x-heroicon-o-book-open class="size-5" aria-hidden="true" />Seguir en la página {{ max(1, $licencia->paginaActual) }}<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                            <a href="{{ route('tienda.show', $destacado->libroId) }}" class="boton-secundario justify-center py-3">Ver ficha</a>
                        @else
                            <a href="{{ route('tienda.show', $destacado->libroId) }}" class="boton-primario justify-center py-3">Ver este libro<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></a>
                            <a href="{{ route('tienda.index', ['categoria' => $destacado->categoriaId]) }}" class="boton-secundario justify-center py-3">Más de {{ $destacado->categoria->nombre }}</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="flex flex-col border-t border-bosque-200 bg-bosque-50 p-5 sm:p-7 lg:border-l lg:border-t-0">
        <h2 class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-sparkles class="size-5 text-tierra" aria-hidden="true" />También puede interesarle</h2>
        <ul class="my-4 grid flex-1 auto-rows-fr gap-3 sm:grid-cols-3 lg:grid-cols-1">
            @foreach ($novedades as $libro)
                <li class="min-w-0">
                    <a href="{{ route('tienda.show', $libro->libroId) }}" class="group flex h-full items-center gap-4 rounded-xl border border-bosque-200 bg-white p-3 transition-[border-color,box-shadow] duration-200 hover:border-bosque-500 hover:shadow-md">
                        <x-portada :libro="$libro" mini class="w-14 shrink-0" />
                        <span class="min-w-0 flex-1">
                            <span class="line-clamp-2 text-sm font-semibold leading-snug">{{ $libro->titulo }}</span>
                            <span class="mt-0.5 block truncate text-xs text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</span>
                            <span class="mt-1 block text-xs font-semibold text-tierra-oscura">{{ $libro->formato->nombre }} · L {{ number_format($libro->precioVenta, 2) }}</span>
                        </span>
                        <x-heroicon-o-chevron-right class="size-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5 sm:hidden lg:block" aria-hidden="true" />
                    </a>
                </li>
            @endforeach
        </ul>
        <a href="#catalogo-region" class="boton-secundario w-full justify-center py-3">Explorar todo el catálogo<x-heroicon-o-arrow-down class="size-4" aria-hidden="true" /></a>
    </div>
</section>
