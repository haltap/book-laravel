@extends('layouts.app')

@section('title', 'Mi estantería')

@php
    use App\Models\Catalogos\EstadoLicencia;
    use App\Models\Catalogos\EstadoFactura;
    use App\Models\Catalogos\EstadoOrden;
    $estadosFisico = [EstadoOrden::CONFIRMADA => ['Reservado', 'Su pedido está confirmado; se paga al recibirlo.'], EstadoOrden::FACTURADA => ['Preparando envío', 'Facturado, listo para enviarse.'], EstadoOrden::ENVIADA => ['En camino', 'Enviado a su dirección.'], EstadoOrden::ENTREGADA => ['Entregado', 'Ya lo tiene en sus manos.']];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight"><x-heroicon-o-book-open class="size-7 text-bosque-700" aria-hidden="true" />Mi estantería</h1>
            <p class="mt-1 text-sm text-stone-600">{{ $libros->count() }} digitales · {{ $fisicos->sum(fn ($o) => $o->detalles->sum('cantidad')) }} físicos · {{ $guardados->count() }} guardados</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('estanteria.biblioteca') }}" class="boton-secundario"><x-heroicon-o-building-library class="size-4" aria-hidden="true" />Biblioteca digital</a>
            <a href="{{ route('pedidos.index') }}" class="boton-secundario"><x-heroicon-o-clipboard-document-list class="size-4" aria-hidden="true" />Mis pedidos</a>
        </div>
    </div>

    <section class="mt-8" aria-labelledby="t-digitales">
        <h2 id="t-digitales" class="flex items-center gap-2 text-xl font-semibold"><x-heroicon-o-device-phone-mobile class="size-5 text-bosque-600" aria-hidden="true" />Libros digitales</h2>
        @if ($libros->isEmpty())
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">Aún no tiene libros digitales. Aparecen aquí cuando se paga su factura.</p>
        @else
            <ul class="estante mt-4">
                @foreach ($libros as $licencia)
                    @php $puede = $licencia->estado->codigo === EstadoLicencia::ACTIVA && $licencia->factura?->estado->codigo === EstadoFactura::PAGADA; $avance = (float) $licencia->porcentajeAvance; @endphp
                    <li class="libro-estante group">
                        <div class="relative">
                            <a @if ($puede) href="{{ route('estanteria.titulo', $licencia->licenciaLecturaId) }}" @elseif (! $licencia->libro->trashed()) href="{{ route('tienda.show', $licencia->libroId) }}" @endif tabindex="-1" aria-hidden="true"><x-portada :libro="$licencia->libro" @class(['opacity-60 grayscale' => ! $puede]) /></a>
                            @if (! $puede)<span class="insignia absolute left-1 top-1 bg-stone-800 text-white">Sin acceso</span>
                            @elseif ($avance >= 100)<span class="insignia absolute left-1 top-1 bg-bosque-700 text-white">Terminado</span>@endif
                        </div>
                        <h3 class="mt-3 text-sm font-semibold leading-snug"><a @unless ($licencia->libro->trashed()) href="{{ route('tienda.show', $licencia->libroId) }}" @endunless class="hover:underline">{{ $licencia->libro->titulo }}</a></h3>
                        @if ($licencia->libro->trashed())<p><span class="insignia bg-stone-200 text-stone-800">Histórico</span></p>@endif
                        @if ($licencia->libro->saga)<p class="text-xs text-tierra-oscura">{{ $licencia->libro->saga }} · tomo {{ $licencia->libro->numeroTomo }}</p>@endif
                        <x-avance-lectura :porcentaje="$licencia->porcentajeAvance" class="mt-2" />
                        @if ($puede)
                            <a href="{{ route('estanteria.leer', $licencia->licenciaLecturaId) }}" class="boton-primario mt-2 w-full"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />{{ $avance > 0 && $avance < 100 ? 'Continuar' : ($avance >= 100 ? 'Releer' : 'Leer ahora') }}<span class="sr-only"> {{ $licencia->libro->titulo }}</span></a>
                        @else
                            <p class="mt-2 text-xs text-stone-600">{{ $licencia->estado->codigo === EstadoLicencia::ACTIVA ? 'Esperando el pago de la factura.' : 'La licencia fue revocada.' }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-10" aria-labelledby="t-fisicos">
        <h2 id="t-fisicos" class="flex items-center gap-2 text-xl font-semibold"><x-heroicon-o-book-open class="size-5 text-bosque-600" aria-hidden="true" />Libros físicos</h2>
        @php $lineasFisicas = $fisicos->flatMap(fn ($o) => $o->detalles->map(fn ($d) => ['orden' => $o, 'detalle' => $d])); @endphp
        @if ($lineasFisicas->isEmpty())
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">Sus compras de libros impresos aparecen aquí desde que el pedido se confirma.</p>
        @else
            <ul class="estante mt-4">
                @foreach ($lineasFisicas as ['orden' => $o, 'detalle' => $d])
                    @php [$etiqueta, $ayuda] = $estadosFisico[$o->estado->codigo] ?? [$o->estado->nombre, '']; @endphp
                    <li class="libro-estante group">
                        <div class="relative">
                            <a @unless ($d->libro->trashed()) href="{{ route('tienda.show', $d->libroId) }}" @endunless tabindex="-1" aria-hidden="true"><x-portada :libro="$d->libro" /></a>
                            <span class="insignia absolute left-1 top-1 bg-tierra-oscura text-white" title="{{ $ayuda }}">{{ $etiqueta }}</span>
                        </div>
                        <h3 class="mt-3 text-sm font-semibold leading-snug"><a @unless ($d->libro->trashed()) href="{{ route('tienda.show', $d->libroId) }}" @endunless class="hover:underline">{{ $d->libro->titulo }}</a></h3>
                        <p class="text-xs text-stone-600">{{ $d->cantidad }} {{ $d->cantidad === 1 ? 'ejemplar' : 'ejemplares' }} · {{ $o->numeroOrden }}</p>
                        <a href="{{ route('pedidos.index') }}" class="boton-secundario mt-2 w-full">Ver pedido<span class="sr-only"> {{ $o->numeroOrden }}</span></a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @foreach ([
        ['favoritos', 'FAVORITO', 'heart', 'Favoritos', 'Aún no tiene favoritos. Pulse el corazón de un libro.'],
        ['deseados', 'EN_ESPERA', 'bell', 'Lista de deseados', 'Aquí van los libros agotados que quiere: le enviamos un correo cuando vuelvan.'],
    ] as [$clave, $codigo, $icono, $titulo, $vacio])
        @php $grupo = $guardados->filter(fn ($g) => $g->tipo->codigo === $codigo); @endphp
        <section class="mt-10 scroll-mt-24" aria-labelledby="t-{{ $clave }}">
            <h2 id="t-{{ $clave }}" class="flex items-center gap-2 text-xl font-semibold"><x-dynamic-component :component="'heroicon-o-'.$icono" class="size-5 text-bosque-600" aria-hidden="true" />{{ $titulo }}</h2>
            @if ($grupo->isEmpty())
                <p class="tarjeta mt-3 p-4 text-sm text-stone-600">{{ $vacio }}</p>
            @else
                <ul class="estante mt-4">
                    @foreach ($grupo as $guardado)
                        <li class="libro-estante group">
                            <div class="relative">
                                <a @unless ($guardado->libro->trashed()) href="{{ route('tienda.show', $guardado->libroId) }}" @endunless tabindex="-1" aria-hidden="true"><x-portada :libro="$guardado->libro" /></a>
                                @if ($codigo === 'EN_ESPERA' && $guardado->libro->existenciasFisicas > 0)<span class="insignia absolute left-1 top-1 bg-bosque-700 text-white">¡Ya hay!</span>@endif
                            </div>
                            <h3 class="mt-3 text-sm font-semibold leading-snug"><a @unless ($guardado->libro->trashed()) href="{{ route('tienda.show', $guardado->libroId) }}" @endunless class="hover:underline">{{ $guardado->libro->titulo }}</a></h3>
                            <p class="text-xs text-stone-600">{{ $guardado->libro->textoExistencias }}</p>
                            <form method="POST" action="{{ route('estanteria.quitar', $guardado->seguimientoLibroId) }}" class="mt-2"
                                  data-confirmar="¿Quitar «{{ $guardado->libro->titulo }}» de {{ $codigo === 'FAVORITO' ? 'sus favoritos' : 'su lista de deseados' }}?" data-confirmar-boton="Sí, quitar" data-confirmar-tono="peligro">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="boton-secundario w-full">Quitar<span class="sr-only"> {{ $guardado->libro->titulo }}</span></button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endforeach

    <section class="mt-10" aria-labelledby="t-facturas">
        <h2 id="t-facturas" class="flex items-center gap-2 text-xl font-semibold"><x-heroicon-o-document-text class="size-5 text-bosque-600" aria-hidden="true" />Mis facturas</h2>
        @if ($facturas->isEmpty())
            <p class="tarjeta mt-3 p-4 text-sm text-stone-600">Todavía no tiene facturas.</p>
        @else
            <ul class="recibos mt-4">
                @foreach ($facturas as $factura)
                    <li class="recibo">
                        <div class="recibo-cabeza">
                            <span>Factura</span>
                            <span @class(['recibo-sello', 'es-pagada' => $factura->estado->codigo === EstadoFactura::PAGADA, 'es-anulada' => $factura->estado->codigo === EstadoFactura::ANULADA])>{{ $factura->estado->nombre }}</span>
                        </div>
                        <h3 class="recibo-numero">{{ $factura->numeroFactura }}</h3>
                        <p class="recibo-fecha">Emitida el {{ $factura->fechaEmision->format('d/m/Y') }}</p>
                        <p class="recibo-total"><span>Total</span><b>L {{ number_format($factura->total, 2) }}</b></p>
                        <a href="{{ route('estanteria.factura', $factura->facturaId) }}" class="boton-secundario w-full"><x-heroicon-o-document-text class="size-4" aria-hidden="true" />Ver factura<span class="sr-only"> {{ $factura->numeroFactura }}</span></a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
