@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Mis pedidos</h1>

    @forelse ($pedidos as $pedido)
        <article class="tarjeta mt-4 p-4 text-sm">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold">{{ $pedido->numeroOrden }} · {{ $pedido->fechaOrden->format('d/m/Y') }}</h2>
                <x-estado-orden :estado="$pedido->estado" />
            </div>
            <ul class="mt-2 text-stone-600">
                @foreach ($pedido->detalles as $detalle)
                    <li>{{ $detalle->cantidad }} × {{ $detalle->libro->titulo }}</li>
                @endforeach
            </ul>
            <p class="mt-2 font-semibold tabular-nums">L {{ number_format($pedido->montoTotal, 2) }} <span class="font-normal text-stone-500">sin ISV</span></p>
            @if ($pedido->estado->codigo === \App\Models\Catalogos\EstadoOrden::PENDIENTE)
                <a href="{{ route('pago.show', $pedido->ordenVentaId) }}" class="boton-primario mt-3"><x-heroicon-o-credit-card class="size-4" aria-hidden="true" />Pagar ahora<span class="sr-only"> el pedido {{ $pedido->numeroOrden }}</span></a>
            @endif
        </article>
    @empty
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">Todavía no tiene pedidos.</div>
    @endforelse

    <div class="mt-4">{{ $pedidos->links() }}</div>
@endsection
