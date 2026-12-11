{{-- Contenido del panel lateral del carrito. Se vuelve a pedir al servidor tras cada cambio. --}}
@php
    $usuario = auth()->user();
    $comprador = $usuario && ! $usuario->esAdmin() && $usuario->hasVerifiedEmail();
    $carrito = app(\App\Services\CarritoService::class);
    $lineas = $comprador ? $carrito->lineas() : collect();
@endphp
<div class="flex min-h-0 flex-1 flex-col" data-cantidad="{{ $comprador ? $carrito->cantidad() : 0 }}">
    @if ($lineas->isEmpty())
        <div class="grid flex-1 place-content-center justify-items-center gap-3 p-6 text-center">
            <span class="grid size-20 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-shopping-bag class="size-10" aria-hidden="true" /></span>
            @if (! $usuario)
                <p class="font-medium">Inicie sesión para usar su carrito.</p>
                <a href="{{ route('login') }}" class="boton-primario">Iniciar sesión</a>
            @elseif (! $comprador)
                <p class="font-medium">Confirme su correo para comprar.</p>
                <a href="{{ route('verification.notice') }}" class="boton-primario">Confirmar correo</a>
            @else
                <p class="font-medium">Su carrito está vacío.</p>
                <p class="text-sm text-stone-600">Su próxima lectura le espera en el catálogo.</p>
            @endif
            <a href="{{ route('tienda.index') }}" class="boton-secundario"><x-heroicon-o-book-open class="size-4" aria-hidden="true" />Explorar el catálogo</a>
        </div>
    @else
        <ul class="min-h-0 flex-1 divide-y divide-stone-100 overflow-y-auto">
            @foreach ($lineas as $linea)
                @include('tienda._linea', ['ajax' => true])
            @endforeach
        </ul>
        <div class="border-t border-stone-200 bg-papel p-4">
            <p class="flex justify-between font-semibold"><span>Subtotal</span><span class="tabular-nums">L {{ number_format($lineas->sum('subtotal'), 2) }}</span></p>
            <p class="text-xs text-stone-600">Sin ISV. No se cobra nada al pedir.</p>
            <a href="{{ route('carrito.index') }}#finalizar" class="boton-primario mt-3 w-full">Finalizar compra<x-heroicon-o-arrow-right class="size-4" aria-hidden="true" /></a>
            <a href="{{ route('carrito.index') }}" class="boton-secundario mt-2 w-full">Ir al carrito completo</a>
        </div>
    @endif
</div>
