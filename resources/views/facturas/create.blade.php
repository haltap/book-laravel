@extends('layouts.app')

@section('title', 'Emitir factura')

@section('content')
<div class="catalogo mx-auto max-w-6xl">
    <x-form-cabecera :volver="\App\Support\Listado::url('facturas')" rotulo="Facturación" :titulo="'Emitir factura'" icono="receipt-percent">
        Se factura una orden confirmada.
    </x-form-cabecera>

    @if ($errors->any())
        <x-aviso tipo="error" class="mt-4">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </x-aviso>
    @endif

    @if ($ordenes->isEmpty())
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">
            <p class="font-medium">No hay órdenes confirmadas pendientes de facturar.</p>
            <p class="mt-1 text-sm">Confirme una orden en <a href="{{ route('ordenes.index') }}" class="text-bosque-800 underline">Órdenes de venta</a>.</p>
        </div>
    @else
        @php
            // Las órdenes con libros digitales solo admiten tarjeta.
            $conDigital = $ordenes->filter(fn ($o) => $o->detalles->contains(fn ($d) => $d->modalidad->codigo === \App\Models\Catalogos\ModalidadLibro::DIGITAL))->modelKeys();
            $seleccionada = (int) old('ordenVentaId', $ordenSeleccionada);
            $soloTarjeta = in_array($seleccionada, $conDigital, true);
            $tarjetaId = $metodos->firstWhere('codigo', \App\Models\Catalogos\MetodoPago::TARJETA)?->metodoPagoId;
            $efectivoId = $metodos->firstWhere('codigo', \App\Models\Catalogos\MetodoPago::EFECTIVO)?->metodoPagoId;
        @endphp
        <form data-factura data-tarjeta="{{ $tarjetaId }}" data-efectivo-id="{{ $efectivoId }}" method="POST" action="{{ route('facturas.store') }}" class="mt-5 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]" novalidate>
        @csrf

        <div class="grid min-w-0 gap-4">
            <x-form-seccion numero="1" titulo="Orden a facturar" ayuda="Solo aparecen las órdenes confirmadas.">
                <div class="sm:col-span-2">
                        <label for="ordenVentaId" class="etiqueta">Orden confirmada <span class="text-red-700">*</span></label>
                        <select id="ordenVentaId" data-buscable="Buscar orden o cliente…" name="ordenVentaId" required class="campo">
                            <option value="">Seleccione…</option>
                            @foreach ($ordenes as $orden)
                                <option value="{{ $orden->ordenVentaId }}" @if (in_array($orden->ordenVentaId, $conDigital, true)) data-digital @endif @selected((string) old('ordenVentaId', $ordenSeleccionada) === (string) $orden->ordenVentaId)>
                                    {{ $orden->numeroOrden }} — {{ $orden->cliente->nombreCompleto }} — L {{ number_format($orden->montoTotal, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('ordenVentaId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
            </x-form-seccion>
            <x-form-seccion numero="2" titulo="Cobro" ayuda="Cómo paga y si lleva descuento.">
                <div>
                        <label for="metodoPagoId" class="etiqueta">Método de pago <span class="text-red-700">*</span></label>
                        {{-- Los pagos con tarjeta de la tienda se facturan solos al aprobarse: lo que
                             llega aquí es un pedido por cobrar, así que se propone efectivo. --}}
                        @php $porDefecto = $soloTarjeta ? $tarjetaId : old('metodoPagoId', $efectivoId); @endphp
                        <select id="metodoPagoId" name="metodoPagoId" required class="campo" aria-describedby="ayuda-metodo">
                            @foreach ($metodos as $metodo)
                                <option value="{{ $metodo->metodoPagoId }}" @selected((string) $porDefecto === (string) $metodo->metodoPagoId) @disabled($soloTarjeta && $metodo->metodoPagoId !== $tarjetaId)>{{ $metodo->nombre }}</option>
                            @endforeach
                        </select>
                        <p id="ayuda-metodo" class="mt-1 text-xs text-stone-600" data-ayuda-metodo>{{ $soloTarjeta ? 'La orden tiene libros digitales: solo se paga con tarjeta.' : 'Detectado: efectivo. Las compras con tarjeta en la tienda se facturan solas.' }}</p>
                        @error('metodoPagoId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                        <div>
                        <label for="descuento" class="etiqueta">Descuento (L)</label>
                        <input id="descuento" type="number" name="descuento" min="0" step="0.01" value="{{ old('descuento', '0.00') }}" class="campo">
                        @error('descuento')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
            </x-form-seccion>
        </div>

        <aside class="tarjeta p-5 text-sm lg:sticky lg:top-24" aria-labelledby="t-lateral">
            <h2 id="t-lateral" class="flex items-center gap-2 font-semibold"><x-heroicon-o-light-bulb class="size-5 text-bosque-600" aria-hidden="true" />Antes de emitir</h2>
            <ul class="mt-3 space-y-2 text-stone-600">
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>El cliente, su RTN y los libros se copian de la orden.</span></li>
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>El ISV ({{ number_format($tasa, 0) }} %) lo calcula el sistema.</span></li>
                <li class="flex gap-2"><x-heroicon-o-check-circle class="size-4 shrink-0 text-bosque-600" aria-hidden="true" /><span>Los montos no se editan: si hay un error, se anula.</span></li>
            </ul>
            <div class="mt-4 grid gap-2">
                <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />Emitir factura</button>
                <a href="{{ \App\Support\Listado::url('facturas') }}" class="boton-secundario w-full">Cancelar</a>
            </div>
        </aside>
    </form>
    @endif
</div>
@endsection
