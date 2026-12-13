{{-- «Encuentre su próxima lectura»: datos reales. $destacado es la lectura en curso del cliente
     (con $licencia) o, si no hay, la última obra agregada; $novedades, otras obras recientes. --}}
<section aria-labelledby="titulo-destacado" data-destacado class="tarjeta grid overflow-hidden rounded-2xl lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]">
    <div class="flex flex-col p-5 sm:p-8">
        <p class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-tierra-oscura">
            <x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $licencia ? 'Continúe donde quedó' : 'Recién llegado' }}
        </p>
        <h1 id="titulo-destacado" class="mt-2 text-balance text-3xl font-semibold leading-tight sm:text-4xl">Encuentre su próxima lectura</h1>

        @if ($destacado)
            <div class="mt-6 flex flex-1 flex-col items-center gap-5 sm:flex-row sm:items-stretch sm:gap-7">
                <a href="{{ route('tienda.show', $destacado->libroId) }}" tabindex="-1" aria-hidden="true"
                   class="portada-ambiente group grid shrink-0 place-items-center self-center rounded-2xl p-4 sm:p-5"
                   @if ($color = \App\Support\ColorPortada::de($destacado)) style="--ambiente: {{ $color }}" @endif>
                    <x-portada :libro="$destacado" detalle class="w-36 shadow-xl sm:w-40" />
                </a>
                <div class="flex w-full min-w-0 flex-col justify-center text-center sm:text-left">
                    <h2 class="text-balance text-xl font-semibold leading-snug sm:text-2xl">{{ $destacado->titulo }}</h2>
                    <p class="mt-1 text-sm text-stone-600">{{ $destacado->autores->pluck('nombreCompleto')->join(', ') }}</p>
                    <ul class="mt-3 flex flex-wrap justify-center gap-2 text-xs font-semibold sm:justify-start" aria-label="Categoría y formato">
                        <li class="insignia border border-bosque-300 bg-bosque-100 text-bosque-900"><x-heroicon-o-tag class="size-3.5" aria-hidden="true" />{{ $destacado->categoria->nombre }}</li>
                        <li class="insignia border border-bosque-300 bg-white text-bosque-900">
                            <x-dynamic-component :component="$destacado->formato->permiteFisico ? 'heroicon-o-book-open' : 'heroicon-o-device-tablet'" class="size-3.5" aria-hidden="true" />{{ $destacado->formato->nombre }}
                        </li>
                    </ul>

                    @if ($licencia)
                        <div class="mx-auto mt-5 w-full max-w-sm sm:mx-0">
                            <p class="mb-1.5 text-left text-xs font-semibold text-stone-600">Su avance</p>
                            <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" />
                        </div>
                        <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-5 w-full justify-center py-3 sm:w-fit">
                            <x-heroicon-o-book-open class="size-5" aria-hidden="true" />Seguir en la página {{ max(1, $licencia->paginaActual) }}<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" />
                        </a>
                    @else
                        <p class="mt-4 flex flex-wrap items-baseline justify-center gap-x-3 sm:justify-start">
                            <span class="text-2xl font-bold tabular-nums text-tierra-oscura">L {{ number_format($destacado->precioVenta, 2) }}</span>
                            <span class="text-sm font-semibold">{{ $destacado->formato->permiteFisico && $destacado->existenciasFisicas > 0 ? $destacado->existenciasFisicas.' en existencia' : 'Disponible en digital' }}</span>
                        </p>
                        <a href="{{ route('tienda.show', $destacado->libroId) }}" class="boton-primario mt-5 w-full justify-center py-3 sm:w-fit">Ver este libro<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></a>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="flex flex-col border-t border-bosque-200 bg-bosque-50 p-5 sm:p-8 lg:border-l lg:border-t-0">
        <h2 class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-sparkles class="size-5 text-tierra" aria-hidden="true" />También puede interesarle</h2>
        <ul class="my-4 grid gap-3 sm:grid-cols-3 lg:grid-cols-1">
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
        <a href="#catalogo-region" class="boton-secundario mt-auto w-full justify-center py-3">Explorar todo el catálogo<x-heroicon-o-arrow-down class="size-4" aria-hidden="true" /></a>
    </div>
</section>
