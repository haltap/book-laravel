@extends('layouts.app')

@section('title', "Corregir {$factura->numeroFactura}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('facturas') }}" class="hover:underline">Facturación</a> /</nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">Corregir factura {{ $factura->numeroFactura }}</h1>
    <p class="mt-1 text-sm text-stone-600">Los montos no se modifican. Para cambiarlos, anule la factura y emita otra.</p>

    <form method="POST" action="{{ route('facturas.update', $factura->facturaId) }}" class="tarjeta mt-6 grid gap-4 p-5 sm:grid-cols-2" novalidate>
        @csrf
        @method('PUT')
        <div>
            <label for="metodoPagoId" class="etiqueta">Método de pago <span class="text-red-700">*</span></label>
            <select id="metodoPagoId" name="metodoPagoId" required class="campo">
                @foreach ($metodos as $metodo)
                    <option value="{{ $metodo->metodoPagoId }}" @selected((string) old('metodoPagoId', $factura->metodoPagoId) === (string) $metodo->metodoPagoId)>{{ $metodo->nombre }}</option>
                @endforeach
            </select>
            @error('metodoPagoId')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="rtnIdentidadCliente" class="etiqueta">RTN o identidad del cliente</label>
            <input id="rtnIdentidadCliente" name="rtnIdentidadCliente" inputmode="numeric" maxlength="14" class="campo"
                   value="{{ old('rtnIdentidadCliente', $factura->rtnIdentidadCliente) }}" placeholder="Vacío = consumidor final">
            @error('rtnIdentidadCliente')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap gap-2 sm:col-span-2">
            <button type="submit" class="boton-primario">Guardar cambios</button>
            <a href="{{ route('facturas.show', $factura->facturaId) }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
