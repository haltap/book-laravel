@php
    $usuario = auth()->user();
    $comprador = $usuario && ! $usuario->esAdmin() && $usuario->hasVerifiedEmail();
@endphp
@if (count($activos))
    <div class="mb-4 flex flex-wrap items-center gap-2" role="group" aria-label="Filtros activos">
        <span class="text-sm font-medium text-stone-700">Filtros activos:</span>
        @foreach ($activos as $activo)
            <a href="{{ $activo['quitar'] }}" class="insignia gap-1 border border-bosque-300 bg-bosque-100 px-3 py-1 text-bosque-800 hover:bg-bosque-200">
                {{ $activo['etiqueta'] }}<x-heroicon-o-x-mark class="size-3.5" aria-hidden="true" /><span class="sr-only">Quitar este filtro</span>
            </a>
        @endforeach
        <a href="{{ route('tienda.index') }}" class="text-sm font-medium text-bosque-800 underline">Limpiar filtros</a>
    </div>
@endif
@if ($libros->isEmpty())
    <div class="tarjeta grid justify-items-center gap-2 px-4 py-12 text-center text-stone-600">
        <span class="grid size-16 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-magnifying-glass class="size-8" aria-hidden="true" /></span>
        <p class="font-medium">No hay libros que cumplan todos los filtros.</p>
        <p class="max-w-md text-sm">
            @if (count($activos) > 1)
                Pruebe quitando alguno de los filtros activos de arriba: cada uno reduce el resultado.
            @elseif (($filtros['disponibilidad'] ?? '') === 'biblioteca')
                Todavía no tiene libros digitales en su biblioteca.
            @else
                Revise la ortografía o busque por el autor o la editorial.
            @endif
        </p>
        <a href="{{ route('tienda.index') }}" class="boton-primario mt-2">Ver todo el catálogo</a>
    </div>
@else
    <ul class="grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($libros as $libro)
            @php
                $hayFisico = $libro->formato->permiteFisico && $libro->existenciasFisicas > 0;
                $digital = $libro->formato->permiteDigital;
                $licenciaId = $digitales['propias']->get($libro->libroId);
                $esperandoPago = $digitales['enCurso']->has($libro->libroId);
                $enCarrito = array_key_exists("{$libro->libroId}-DIGITAL", session('carrito', []));
                $vendeDigital = $digital && ! $licenciaId && ! $esperandoPago && ! $enCarrito;
                // Solo se agrega directo si hay una única forma de comprarlo.
                $rapida = $hayFisico && ! $vendeDigital ? 'FISICA' : (! $hayFisico && $vendeDigital ? 'DIGITAL' : null);
                $etiquetaFormato = $libro->formato->permiteFisico && $digital ? 'Híbrido' : ($digital ? 'Digital' : 'Físico');
                $agotadoFisico = $libro->formato->permiteFisico && $libro->existenciasFisicas === 0;
                // Indicador de existencias: [color del punto, texto]
                $stock = match (true) {
                    ! $libro->formato->permiteFisico => ['bg-bosque-500', 'Solo digital'],
                    $agotadoFisico => ['bg-red-700', 'Agotado'.($digital ? ' · disponible en digital' : '')],
                    $libro->existenciasFisicas <= \App\Models\Libro::POCAS_UNIDADES => ['bg-tierra', 'Últimas '.$libro->existenciasFisicas.' unidades'],
                    default => ['bg-bosque-500', 'Disponible · '.$libro->existenciasFisicas.' en existencia'],
                };
            @endphp
            <li class="group tarjeta flex flex-col p-3 transition duration-200 hover:-translate-y-1 hover:border-bosque-300 hover:shadow-lg sm:p-4">
                <div class="relative mb-3">
                    <a href="{{ route('tienda.show', $libro->libroId) }}" tabindex="-1" aria-hidden="true" class="block"><x-portada :libro="$libro" /></a>
                    <div class="pointer-events-none absolute inset-x-2 top-2 flex flex-wrap items-start justify-between gap-1">
                        <span @class(['insignia', 'bg-bosque-700 text-white' => $etiquetaFormato === 'Físico', 'bg-tierra-oscura text-white' => $etiquetaFormato === 'Digital', 'border border-bosque-300 bg-bosque-100 text-bosque-800' => $etiquetaFormato === 'Híbrido'])>{{ $etiquetaFormato }}</span>
                        @if (in_array($libro->libroId, $nuevos, true))
                            <span class="insignia bg-white text-tierra-oscura ring-1 ring-tierra"><x-heroicon-o-sparkles class="size-3" aria-hidden="true" />Nuevo</span>
                        @endif
                    </div>
                </div>
                <p class="text-xs uppercase tracking-wide text-stone-600">{{ $libro->categoria->nombre }}</p>
                <h2 class="mt-1 text-lg font-semibold leading-snug"><a href="{{ route('tienda.show', $libro->libroId) }}" class="hover:underline">{{ $libro->titulo }}</a></h2>
                <p class="text-sm text-stone-600">{{ $libro->autores->pluck('nombreCompleto')->join(', ') }}</p>
                <p class="mt-2 flex items-center gap-1.5 text-xs font-medium text-stone-700"><span class="size-2 shrink-0 rounded-full {{ $stock[0] }}" aria-hidden="true"></span>{{ $stock[1] }}</p>
                @if ($licenciaId)
                    <p class="mt-1 flex items-center gap-1 text-xs font-semibold text-bosque-700"><x-heroicon-o-check-circle class="size-4" aria-hidden="true" />Ya en su biblioteca</p>
                @elseif ($esperandoPago)
                    <p class="mt-1 text-xs font-semibold text-tierra-oscura">Digital pedido · esperando pago</p>
                @elseif ($enCarrito)
                    <p class="mt-1 text-xs font-semibold text-bosque-700">Digital en su carrito</p>
                @endif
                <div class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-4">
                    <span class="text-lg font-semibold tabular-nums text-tierra-oscura">L {{ number_format($libro->precioVenta, 2) }}</span>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('tienda.show', $libro->libroId) }}" class="boton-icono border border-stone-300" title="Ver libro">
                            <x-heroicon-o-eye class="size-5" aria-hidden="true" /><span class="sr-only">Ver libro {{ $libro->titulo }}</span>
                        </a>
                        @if ($licenciaId)
                            <a href="{{ route('estanteria.titulo', $licenciaId) }}" class="boton-primario">Leer ahora<span class="sr-only"> {{ $libro->titulo }}</span></a>
                        @endif
                        @if ($comprador)
                            <form method="POST" action="{{ route('estanteria.guardar') }}">
                                @csrf
                                <input type="hidden" name="libroId" value="{{ $libro->libroId }}">
                                <input type="hidden" name="tipo" value="{{ $agotadoFisico && ! $rapida ? 'EN_ESPERA' : 'FAVORITO' }}">
                                <button type="submit" class="boton-icono border border-stone-300">
                                    @if ($agotadoFisico && ! $rapida)
                                        <x-heroicon-o-bell class="size-5" aria-hidden="true" /><span class="sr-only">Avisarme cuando haya existencias de {{ $libro->titulo }}</span>
                                    @else
                                        <x-heroicon-o-heart class="size-5" aria-hidden="true" /><span class="sr-only">Guardar {{ $libro->titulo }} en favoritos</span>
                                    @endif
                                </button>
                            </form>
                        @endif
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
    <p data-total>{{ $libros->total() }} {{ $libros->total() === 1 ? 'libro' : 'libros' }} en total</p>
    {{ $libros->onEachSide(1)->links() }}
</div>
