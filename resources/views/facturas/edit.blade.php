@extends('layouts.app')

@section('title', "Corregir {$factura->numeroFactura}")

@section('content')
<div class="catalogo mx-auto max-w-6xl">
    <x-form-cabecera :volver="\App\Support\Listado::url('facturas')" rotulo="Facturación" :titulo="'Corregir factura '.$factura->numeroFactura" icono="pencil-square">
        Corrija los datos de la factura sin cambiar sus montos.
    </x-form-cabecera>

    <form method="POST" action="{{ route('facturas.update', $factura->facturaId) }}" class="mt-5 grid items-start gap-4 lg:grid-cols-[minmax(0,1fr)_20rem]" novalidate>
        @csrf
        @method('PUT')

        <div class="grid min-w-0 gap-4">
            <x-form-seccion numero="1" titulo="Datos que se pueden corregir" ayuda="Método de pago e identificación del cliente.">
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
            </x-form-seccion>
        </div>

        <x-separador titulo="Recuerde" icono="document-text" :consejos="[
            'Los montos no se modifican.',
            'Para cambiarlos, anule la factura y emita otra.',
        ]">
            <button type="submit" class="boton-primario w-full"><x-heroicon-o-check class="size-4" aria-hidden="true" />Guardar cambios</button>
            <a href="{{ route('facturas.show', $factura->facturaId) }}" class="boton-secundario w-full">Cancelar</a>
        </x-separador>
    </form>
</div>
@endsection
