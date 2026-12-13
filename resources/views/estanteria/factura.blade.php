@extends('layouts.app')

@section('title', "Factura {$factura->numeroFactura}")

@section('content')
    <nav class="text-sm text-stone-600 print:hidden"><a href="{{ route('estanteria.index') }}" class="hover:underline">Mi estantería</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">Factura {{ $factura->numeroFactura }} <x-estado-factura :estado="$factura->estado" /></h1>
        <button type="button" class="boton-secundario" data-imprimir>Imprimir o guardar en PDF</button>
    </div>

    <x-comprobante :factura="$factura" />
@endsection
