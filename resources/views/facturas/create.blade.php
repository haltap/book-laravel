@extends('layouts.app')

@section('title', 'Emitir factura')

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('facturas') }}" class="hover:underline">Facturación</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">Emitir factura</h1>
    <p class="mt-1 text-sm text-stone-600">Se factura una orden confirmada. El cliente, su RTN y los libros se copian de la orden; el ISV ({{ number_format($tasa, 0) }} %) lo calcula el sistema.</p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @if ($ordenes->isEmpty())
        <div class="tarjeta mt-6 px-4 py-10 text-center text-stone-600">
            <p class="font-medium">No hay órdenes confirmadas pendientes de facturar.</p>
            <p class="mt-1 text-sm">Confirme una orden en <a href="{{ route('ordenes.index') }}" class="text-bosque-800 underline">Órdenes de venta</a>.</p>
        </div>
    @else
        <form method="POST" action="{{ route('facturas.store') }}" class="tarjeta mt-6 grid gap-4 p-5 sm:grid-cols-2" novalidate>
            @csrf
            <div class="sm:col-span-2">
                <label for="ordenVentaId" class="etiqueta">Orden confirmada <span class="text-red-700">*</span></label>
                <select id="ordenVentaId" name="ordenVentaId" required class="campo">
                    <option value="">Seleccione…</option>
                    @foreach ($ordenes as $orden)
                        <option value="{{ $orden->ordenVentaId }}" @selected((string) old('ordenVentaId', $ordenSeleccionada) === (string) $orden->ordenVentaId)>
                            {{ $orden->numeroOrden }} — {{ $orden->cliente->nombreCompleto }} — L {{ number_format($orden->montoTotal, 2) }}
                        </option>
                    @endforeach
                </select>
                @error('ordenVentaId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="metodoPagoId" class="etiqueta">Método de pago <span class="text-red-700">*</span></label>
                <select id="metodoPagoId" name="metodoPagoId" required class="campo">
                    <option value="">Seleccione…</option>
                    @foreach ($metodos as $metodo)
                        <option value="{{ $metodo->metodoPagoId }}" @selected((string) old('metodoPagoId') === (string) $metodo->metodoPagoId)>{{ $metodo->nombre }}</option>
                    @endforeach
                </select>
                @error('metodoPagoId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="descuento" class="etiqueta">Descuento (L)</label>
                <input id="descuento" type="number" name="descuento" min="0" step="0.01" value="{{ old('descuento', '0.00') }}" class="campo">
                @error('descuento')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div class="flex flex-wrap gap-2 sm:col-span-2">
                <button type="submit" class="boton-primario">Emitir factura</button>
                <a href="{{ \App\Support\Listado::url('facturas') }}" class="boton-secundario">Cancelar</a>
            </div>
        </form>
    @endif
@endsection
