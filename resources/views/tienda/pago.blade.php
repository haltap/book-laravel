@extends('layouts.app')

@section('title', 'Pagar pedido')

@section('content')
    <h1 class="flex items-center gap-2 text-2xl font-semibold tracking-tight"><x-heroicon-o-credit-card class="size-7 text-bosque-700" aria-hidden="true" />Pagar el pedido {{ $pedido->numeroOrden }}</h1>
    <p class="mt-1 text-sm text-stone-600">Su pedido (orden de compra) <strong>{{ $pedido->numeroOrden }}</strong> espera el pago. Elija cómo pagarlo; con tarjeta es una simulación: no se cobra nada y no se guarda su número.</p>

    @if (session('pago_rechazado'))
        <x-aviso tipo="error" titulo="Pago rechazado" class="mt-4">{{ session('pago_rechazado') }} Puede intentarlo con otra tarjeta.</x-aviso>
    @endif
    @error('pago')<x-aviso tipo="error" class="mt-4">{{ $message }}</x-aviso>@enderror

    <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_22rem]">
        <form method="POST" action="{{ route('pago.store', $pedido->ordenVentaId) }}" data-pago novalidate class="tarjeta grid gap-4 p-5 sm:grid-cols-2" aria-labelledby="titulo-tarjeta">
            @csrf
            <h2 id="titulo-tarjeta" class="text-lg font-semibold sm:col-span-2">Forma de pago</h2>

            <fieldset class="grid gap-3 sm:col-span-2 sm:grid-cols-2" data-metodos>
                <legend class="sr-only">Elija cómo pagar</legend>
                @php $metodo = old('metodo', 'TARJETA'); @endphp
                <label class="metodo-pago">
                    <input type="radio" name="metodo" value="TARJETA" class="peer sr-only" @checked($metodo !== 'EFECTIVO' || ! $soloFisico)>
                    <span class="metodo-pago-caja"><x-heroicon-o-credit-card class="size-6" aria-hidden="true" /><span><strong class="block">Tarjeta</strong><span class="text-xs">Se factura y paga ahora. Activa al instante lo digital.</span></span></span>
                </label>
                <label @class(['metodo-pago', 'opacity-60' => ! $soloFisico])>
                    <input type="radio" name="metodo" value="EFECTIVO" class="peer sr-only" @checked($metodo === 'EFECTIVO' && $soloFisico) @disabled(! $soloFisico) aria-describedby="ayuda-efectivo">
                    <span class="metodo-pago-caja"><x-heroicon-o-banknotes class="size-6" aria-hidden="true" /><span><strong class="block">Efectivo</strong><span id="ayuda-efectivo" class="text-xs">{{ $soloFisico ? 'Paga al recibir. El pedido queda confirmado y la factura se emite al cobrar.' : 'No disponible: su pedido incluye libros digitales, que se pagan con tarjeta.' }}</span></span></span>
                </label>
            </fieldset>
            @error('metodo')<p class="text-sm text-red-700 sm:col-span-2">{{ $message }}</p>@enderror

            <div data-panel-metodo="TARJETA" class="grid gap-4 sm:col-span-2 sm:grid-cols-2">
            <h3 class="text-base font-semibold sm:col-span-2">Datos de la tarjeta</h3>

            <div class="sm:col-span-2">
                <label for="numero" class="etiqueta">Número de tarjeta <span class="text-red-700">*</span></label>
                <input id="numero" name="numero" type="text" inputmode="numeric" autocomplete="cc-number" maxlength="23" placeholder="4242 4242 4242 4242" class="campo tabular-nums" required
                       @error('numero') aria-invalid="true" aria-describedby="error-numero" @enderror>
                @error('numero')<p id="error-numero" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label for="nombre" class="etiqueta">Nombre en la tarjeta <span class="text-red-700">*</span></label>
                <input id="nombre" name="nombre" type="text" autocomplete="cc-name" maxlength="60" value="{{ old('nombre') }}" class="campo" required
                       @error('nombre') aria-invalid="true" aria-describedby="error-nombre" @enderror>
                @error('nombre')<p id="error-nombre" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="vence" class="etiqueta">Vence (MM/AA) <span class="text-red-700">*</span></label>
                <input id="vence" name="vence" type="text" inputmode="numeric" autocomplete="cc-exp" maxlength="5" placeholder="08/29" value="{{ old('vence') }}" class="campo tabular-nums" required
                       @error('vence') aria-invalid="true" aria-describedby="error-vence" @enderror>
                @error('vence')<p id="error-vence" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="cvv" class="etiqueta">Código de seguridad <span class="text-red-700">*</span></label>
                <input id="cvv" name="cvv" type="password" inputmode="numeric" autocomplete="cc-csc" maxlength="4" placeholder="123" class="campo tabular-nums" required
                       @error('cvv') aria-invalid="true" aria-describedby="error-cvv" @enderror>
                @error('cvv')<p id="error-cvv" class="mt-1 text-xs text-red-700">{{ $message }}</p>@enderror
            </div>

            </div>

            <div data-panel-metodo="EFECTIVO" hidden class="aviso-restriccion sm:col-span-2" role="note">
                <x-heroicon-o-banknotes class="mt-0.5 size-5 shrink-0" aria-hidden="true" />
                <span>Pagará <strong>L {{ number_format($subtotal + $isv, 2) }}</strong> en efectivo al recibir su pedido. Al confirmar, reservamos sus libros; el personal emite la factura y la marca como pagada cuando se cobre.</span>
            </div>

            <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
                <button type="submit" class="boton-primario" data-pago-boton data-texto-tarjeta="Pagar L {{ number_format($subtotal + $isv, 2) }}" data-texto-efectivo="Confirmar pedido (pago en efectivo)"><x-heroicon-o-lock-closed class="size-4" aria-hidden="true" /><span data-pago-texto>Pagar L {{ number_format($subtotal + $isv, 2) }}</span></button>
                <a href="{{ route('pedidos.index') }}" class="boton-secundario">Pagar después</a>
            </div>
            <p data-pago-estado role="status" aria-live="polite" class="min-h-5 text-sm text-stone-600 sm:col-span-2"></p>
        </form>

        <div class="grid gap-4">
            <section class="tarjeta p-5 text-sm" aria-labelledby="titulo-resumen">
                <h2 id="titulo-resumen" class="text-lg font-semibold">Resumen</h2>
                <ul class="mt-3 divide-y divide-stone-100">
                    @foreach ($pedido->detalles as $detalle)
                        <li class="flex justify-between gap-3 py-2">
                            <span>{{ $detalle->cantidad }} × {{ $detalle->libro->titulo }} <span class="text-stone-500">({{ $detalle->modalidad->codigo === 'DIGITAL' ? 'digital' : 'físico' }})</span></span>
                            <span class="whitespace-nowrap tabular-nums">L {{ number_format($detalle->cantidad * $detalle->precioUnitario, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-3 grid grid-cols-2 gap-y-1 tabular-nums">
                    <dt>Subtotal</dt><dd class="text-right">L {{ number_format($subtotal, 2) }}</dd>
                    <dt>ISV (15 %)</dt><dd class="text-right">L {{ number_format($isv, 2) }}</dd>
                    <dt class="font-semibold">Total</dt><dd class="text-right font-semibold">L {{ number_format($subtotal + $isv, 2) }}</dd>
                </dl>
            </section>

            <section class="rounded-xl border border-bosque-200 bg-bosque-100 p-5 text-sm" aria-labelledby="titulo-pruebas">
                <h2 id="titulo-pruebas" class="font-semibold">Tarjetas de prueba</h2>
                <p class="mt-1 text-stone-700">Cualquier fecha futura y cualquier código de 3 dígitos.</p>
                <ul class="mt-2 grid gap-1">
                    @foreach ($tarjetas as [$numero, $resultado])
                        <li class="flex justify-between gap-2"><code class="tabular-nums">{{ $numero }}</code><span>{{ $resultado }}</span></li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
