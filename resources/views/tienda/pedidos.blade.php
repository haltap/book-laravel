@extends('layouts.app')

@section('title', 'Mis pedidos')

@php
    use App\Models\Catalogos\EstadoOrden;
    use App\Models\Catalogos\EstadoFactura;
    use App\Models\Factura;
    $pasos = [EstadoOrden::PENDIENTE => 'Pedido', EstadoOrden::CONFIRMADA => 'Confirmado', EstadoOrden::FACTURADA => 'Facturado', EstadoOrden::ENVIADA => 'Enviado', EstadoOrden::ENTREGADA => 'Entregado'];
@endphp

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight"><x-heroicon-o-clipboard-document-list class="size-7 text-bosque-700" aria-hidden="true" />Mis pedidos</h1>
            <p class="mt-1 text-sm text-stone-600">{{ $totalTodos }} {{ $totalTodos === 1 ? 'pedido' : 'pedidos' }} en total.</p>
        </div>
        <a href="{{ route('estanteria.index') }}" class="boton-secundario"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />Mi estantería</a>
    </div>

    @if ($pedidos->count() > 1)
        <div class="mt-4 flex justify-end">
            <button type="button" class="boton-secundario" data-pedidos-todos aria-pressed="false">
                <x-heroicon-o-chevron-double-up class="size-4" data-icono-contraer aria-hidden="true" />
                <x-heroicon-o-chevron-double-down class="size-4" data-icono-expandir hidden aria-hidden="true" />
                <span data-pedidos-todos-texto>Contraer todos</span>
            </button>
        </div>
    @endif

    @error('pedido')<x-aviso tipo="error" class="mt-4">{{ $message }}</x-aviso>@enderror

    <nav aria-label="Filtrar pedidos por estado" class="mt-5 flex flex-wrap gap-2 text-sm">
        <a href="{{ route('pedidos.index') }}" @class(['pedido-pestana', 'pedido-pestana-activa' => ! $grupo]) @if (! $grupo) aria-current="page" @endif>Todos <span class="pedido-cuenta">{{ $totalTodos }}</span></a>
        @foreach ($grupos as $clave => $g)
            <a href="{{ route('pedidos.index', ['estado' => $clave]) }}" @class(['pedido-pestana', 'pedido-pestana-activa' => $grupo === $clave]) @if ($grupo === $clave) aria-current="page" @endif>{{ $g['texto'] }} <span class="pedido-cuenta">{{ $g['total'] }}</span></a>
        @endforeach
    </nav>

    @forelse ($pedidos as $pedido)
        @php
            $codigo = $pedido->estado->codigo;
            $factura = $pedido->facturas->first(fn ($f) => $f->estado->codigo !== EstadoFactura::ANULADA);
            $subtotal = (float) $pedido->montoTotal;
            $total = $factura ? (float) $factura->total : round($subtotal * (1 + Factura::TASA_ISV / 100), 2);
            $hayDigital = $pedido->detalles->contains(fn ($d) => $d->modalidad->codigo === 'DIGITAL');
            $soloDigital = $pedido->detalles->every(fn ($d) => $d->modalidad->codigo === 'DIGITAL');
            $pagada = $factura?->estado->codigo === EstadoFactura::PAGADA;
            // Lo digital no se envía: su línea termina cuando el libro queda disponible en la biblioteca.
            $linea = $soloDigital ? ['Pedido', 'Confirmado', 'Pagado', 'Disponible'] : array_values($pasos);
            $paso = $soloDigital
                ? match ($codigo) {
                    EstadoOrden::PENDIENTE => 0,
                    EstadoOrden::CONFIRMADA => 1,
                    EstadoOrden::FACTURADA => $pagada ? 3 : 1,
                    EstadoOrden::ENVIADA, EstadoOrden::ENTREGADA => 3,
                    default => false,
                }
                : array_search($codigo, array_keys($pasos), true);
            $metodo = $factura?->metodoPago->nombre ?? ($codigo === EstadoOrden::CONFIRMADA ? 'Efectivo al recibir' : ($codigo === EstadoOrden::PENDIENTE ? 'Se elige al pagar' : '—'));
        @endphp
        @php
            $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
            $libros = $pedido->detalles->sum('cantidad');
        @endphp
        <article class="tarjeta pedido-ficha mt-5 overflow-hidden text-sm" aria-labelledby="pedido-{{ $pedido->ordenVentaId }}">
            <header class="pedido-encabezado">
                <time class="pedido-fecha" datetime="{{ $pedido->fechaOrden->toDateString() }}">
                    <b>{{ $pedido->fechaOrden->format('d') }}</b>
                    <span>{{ $meses[$pedido->fechaOrden->month - 1] }} {{ $pedido->fechaOrden->year }}</span>
                </time>
                <div class="min-w-0 grow">
                    <p class="pedido-rotulo">Pedido</p>
                    <h2 id="pedido-{{ $pedido->ordenVentaId }}" class="text-lg font-semibold tabular-nums">{{ $pedido->numeroOrden }}</h2>
                    <p class="hidden text-xs text-stone-600" data-pedido-resumen hidden>{{ $libros }} {{ $libros === 1 ? 'libro' : 'libros' }} · <span class="font-semibold tabular-nums text-tierra-oscura">L {{ number_format($total, 2) }}</span></p>
                </div>
                <p @class(['pedido-sello', 'es-pendiente' => in_array($codigo, [EstadoOrden::PENDIENTE, EstadoOrden::CONFIRMADA], true), 'es-anulado' => $codigo === EstadoOrden::CANCELADA])>{{ $pedido->estado->nombre }}</p>
                <button type="button" class="boton-icono size-8" data-pedido-alternar aria-expanded="true" aria-controls="cuerpo-{{ $pedido->ordenVentaId }}">
                    <x-heroicon-o-chevron-up class="size-5 transition-transform" aria-hidden="true" />
                    <span class="sr-only" data-pedido-alternar-texto>Contraer el pedido {{ $pedido->numeroOrden }}</span>
                </button>
            </header>

            <div id="cuerpo-{{ $pedido->ordenVentaId }}" data-pedido-cuerpo>
            @if ($codigo === EstadoOrden::CANCELADA)
                <p class="flex items-center gap-2 border-b border-red-100 bg-red-50 px-4 py-2 text-red-800"><x-heroicon-o-x-circle class="size-4 shrink-0" aria-hidden="true" />Pedido cancelado: no se realizó ningún cobro.</p>
            @elseif ($paso !== false)
                <ol class="pedido-linea" aria-label="Avance del pedido">
                    @foreach ($linea as $i => $texto)
                        <li @class(['pedido-hito', 'pedido-hito-hecho' => $i <= $paso]) @if ($i === $paso) aria-current="step" @endif>
                            <span class="pedido-punto" aria-hidden="true"></span><span>{{ $texto }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif

            <ul class="pedido-libros">
                @foreach ($pedido->detalles as $d)
                    <li>
                        <a @unless ($d->libro->trashed()) href="{{ route('tienda.show', $d->libroId) }}" @endunless tabindex="-1" aria-hidden="true" class="pedido-portada"><x-portada :libro="$d->libro" mini /></a>
                        <div class="min-w-0 flex-1">
                            <p class="pedido-titulo"><a @unless ($d->libro->trashed()) href="{{ route('tienda.show', $d->libroId) }}" @endunless class="hover:underline">{{ $d->libro->titulo }}</a>@if ($d->libro->trashed()) <span class="insignia bg-stone-200 text-stone-800">Histórico</span>@endif</p>
                            <p class="mt-1 flex flex-wrap items-center gap-x-2 text-xs text-stone-600">
                                <span class="insignia border border-tierra bg-[#F3E9DF] text-tierra-oscura">{{ $d->modalidad->codigo === 'DIGITAL' ? 'Digital' : 'Físico' }}</span>
                                <span class="tabular-nums">{{ $d->cantidad }} × L {{ number_format($d->precioUnitario, 2) }}</span>
                            </p>
                        </div>
                        <p class="whitespace-nowrap font-semibold tabular-nums">L {{ number_format($d->cantidad * $d->precioUnitario, 2) }}</p>
                    </li>
                @endforeach
            </ul>
            </div>

            <footer class="pedido-recibo">
                <dl class="pedido-cuentas" data-pedido-detalle>
                    <dt class="text-stone-600">Subtotal</dt><dd class="text-right">L {{ number_format($subtotal, 2) }}</dd>
                    <dt class="text-stone-600">ISV ({{ number_format(Factura::TASA_ISV, 0) }} %)</dt><dd class="text-right">L {{ number_format($total - $subtotal + ($factura ? (float) $factura->descuento : 0), 2) }}</dd>
                    @if ($factura && (float) $factura->descuento > 0)<dt class="text-stone-600">Descuento</dt><dd class="text-right">− L {{ number_format($factura->descuento, 2) }}</dd>@endif
                    <dt class="pedido-total">Total</dt><dd class="pedido-total text-right">L {{ number_format($total, 2) }}</dd>
                    <dt class="text-stone-600">Pago</dt><dd class="text-right">{{ $metodo }}</dd>
                </dl>
                <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                    @if ($codigo === EstadoOrden::PENDIENTE)
                        <a href="{{ route('pago.show', $pedido->ordenVentaId) }}" class="boton-primario"><x-heroicon-o-credit-card class="size-4" aria-hidden="true" />Pagar ahora<span class="sr-only"> el pedido {{ $pedido->numeroOrden }}</span></a>
                        <form method="POST" action="{{ route('pedidos.cancelar', $pedido->ordenVentaId) }}"
                              data-confirmar="¿Cancelar el pedido {{ $pedido->numeroOrden }}? Se anula sin ningún cobro y deberá volver a hacerlo si lo quiere después."
                              data-confirmar-boton="Sí, cancelar pedido" data-confirmar-tono="peligro">
                            @csrf
                            <button type="submit" class="boton-secundario">Cancelar pedido<span class="sr-only"> {{ $pedido->numeroOrden }}</span></button>
                        </form>
                    @endif
                    @if ($factura)
                        <a href="{{ route('estanteria.factura', $factura->facturaId) }}" class="boton-secundario"><x-heroicon-o-document-text class="size-4" aria-hidden="true" />Ver factura<span class="sr-only"> {{ $factura->numeroFactura }}</span></a>
                    @endif
                    @if ($hayDigital && $factura?->estado->codigo === EstadoFactura::PAGADA)
                        <a href="{{ route('estanteria.biblioteca') }}" class="boton-secundario"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />Leer ahora</a>
                    @endif
                </div>
            </footer>
        </article>
    @empty
        <div class="tarjeta mt-6 grid justify-items-center gap-3 px-4 py-12 text-center">
            <span class="grid size-16 place-items-center rounded-full bg-bosque-100 text-bosque-700"><x-heroicon-o-shopping-bag class="size-8" aria-hidden="true" /></span>
            <p class="font-medium">{{ $grupo ? 'No tiene pedidos en este estado.' : 'Todavía no tiene pedidos.' }}</p>
            @if ($grupo)<a href="{{ route('pedidos.index') }}" class="boton-secundario">Ver todos mis pedidos</a>@else<a href="{{ route('tienda.index') }}" class="boton-primario">Explorar el catálogo</a>@endif
        </div>
    @endforelse

    <x-resultados :paginador="$pedidos" singular="pedido" plural="pedidos" />
@endsection
