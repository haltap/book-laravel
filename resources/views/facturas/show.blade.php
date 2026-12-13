@extends('layouts.app')

@php use App\Models\Catalogos\EstadoFactura; @endphp

@section('title', "Factura {$factura->numeroFactura}")

@section('content')
    {{-- Las licencias de lectura son solo de lo digital; las existencias, solo de lo impreso. --}}
    @php
        $conDigital = $factura->detalles->contains(fn ($d) => $d->modalidad->codigo === \App\Models\Catalogos\ModalidadLibro::DIGITAL);
        $conFisico = $factura->detalles->contains(fn ($d) => $d->modalidad->codigo === \App\Models\Catalogos\ModalidadLibro::FISICA);
    @endphp
    @php $esEfectivo = $factura->metodoPago->codigo === 'EFECTIVO'; @endphp
    <nav class="text-sm text-stone-600 print:hidden"><a href="{{ \App\Support\Listado::url('facturas') }}" class="hover:underline">Facturación</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Factura {{ $factura->numeroFactura }} <x-estado-factura :estado="$factura->estado" />
        </h1>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="boton-secundario" data-imprimir>Imprimir o guardar en PDF</button>
            @if ($factura->estado->codigo === EstadoFactura::EMITIDA)
                <a href="{{ route('facturas.edit', $factura->facturaId) }}" class="boton-secundario">Corregir</a>
                @unless ($esEfectivo)
                    <form method="POST" action="{{ route('facturas.pagar', $factura->facturaId) }}"
                          data-confirmar="¿Registrar el pago de L {{ number_format($factura->total, 2) }}?{{ $conDigital ? ' Se activarán las licencias de los libros digitales.' : '' }}">
                        @csrf
                        <button type="submit" class="boton-primario">Registrar pago</button>
                    </form>
                @else
                    <a href="#cobro-efectivo" class="boton-primario">Cobrar en efectivo</a>
                @endunless
            @endif
            @if ($factura->estado->codigo === EstadoFactura::ANULADA)
                <form method="POST" action="{{ route('facturas.destroy', $factura->facturaId) }}"
                      data-confirmar="¿Eliminar la factura anulada {{ $factura->numeroFactura }}? Dejará de aparecer en el listado.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="boton-peligro">Eliminar</button>
                </form>
            @endif
        </div>
    </div>

    @if ($esEfectivo && $factura->estado->codigo === EstadoFactura::EMITIDA)
        <section id="cobro-efectivo" class="tarjeta bajo-factura mt-6 scroll-mt-24 border-l-4 border-l-tierra p-5 print:hidden" aria-labelledby="t-cobro">
            <h2 id="t-cobro" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-banknotes class="size-6 text-tierra" aria-hidden="true" />Cobro en efectivo</h2>
            <p class="mt-1 text-sm text-stone-600">Escriba el efectivo que entregó el cliente. Debe cubrir el total de <strong class="tabular-nums">L {{ number_format($factura->total, 2) }}</strong>; el cambio se calcula solo.</p>
            <form method="POST" action="{{ route('facturas.pagar', $factura->facturaId) }}" novalidate data-efectivo data-total="{{ $factura->total }}" class="mt-4 grid items-end gap-4 sm:grid-cols-[1fr_1fr_auto]">
                @csrf
                <div>
                    <label for="montoRecibido" class="etiqueta">Efectivo recibido (L) <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span></label>
                    <input id="montoRecibido" name="montoRecibido" type="text" inputmode="decimal" autocomplete="off" value="{{ old('montoRecibido') }}" placeholder="{{ number_format($factura->total, 2, '.', '') }}" class="campo tabular-nums" required
                           @error('montoRecibido') aria-invalid="true" aria-describedby="error-monto" @enderror>
                    @error('montoRecibido')<p id="error-monto" class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <div>
                    <span class="etiqueta">Cambio a entregar</span>
                    <p class="rounded-lg bg-bosque-50 px-3 py-2 text-lg font-semibold tabular-nums" data-cambio role="status" aria-live="polite">L 0.00</p>
                </div>
                <button type="submit" class="boton-primario">Registrar pago</button>
            </form>
        </section>
    @endif

    <x-comprobante :factura="$factura" :enlace-orden="route('ordenes.show', $factura->ordenVentaId)" />

    @if ($factura->licencias->isNotEmpty())
        <section class="tarjeta bajo-factura mt-6 p-5 print:hidden" aria-labelledby="t-licencias">
            <h2 id="t-licencias" class="flex items-center gap-2 text-lg font-semibold"><x-heroicon-o-key class="size-5 text-tierra-oscura" aria-hidden="true" />Licencias de lectura</h2>
            <p class="mb-2 text-sm text-stone-600">Los accesos que esta factura abrió en la biblioteca del cliente.</p>
            <ul>
                @foreach ($factura->licencias as $licencia)
                    @php $activa = $licencia->estado->codigo === 'ACTIVA'; @endphp
                    <li class="licencia-ficha">
                        <span class="licencia-icono" aria-hidden="true"><x-dynamic-component :component="$activa ? 'heroicon-o-book-open' : 'heroicon-o-lock-closed'" class="size-5" /></span>
                        <div class="min-w-0 grow">
                            <p class="font-display text-base font-semibold">{{ $factura->detalles->firstWhere('libroId', $licencia->libroId)?->tituloLibro }}</p>
                            <span class="licencia-codigo">{{ $licencia->codigoLicencia }}</span>
                        </div>
                        <span @class(['licencia-estado', 'es-revocada' => ! $activa])>{{ $licencia->estado->nombre }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if (in_array($factura->estado->codigo, [EstadoFactura::EMITIDA, EstadoFactura::PAGADA], true))
        <section class="anulacion bajo-factura mt-6 print:hidden">
            <h2 class="flex items-center gap-2 text-lg font-semibold text-red-800"><x-heroicon-o-exclamation-triangle class="size-5" aria-hidden="true" />Anular factura</h2>
            <p class="mt-1 text-sm text-stone-600">La orden quedará cancelada{{ $conFisico ? ', se devolverán las existencias' : '' }}{{ $conDigital ? ' y se revocarán las licencias de lectura' : '' }}.</p>
            <form method="POST" action="{{ route('facturas.anular', $factura->facturaId) }}" class="mt-3 flex flex-col gap-2 sm:flex-row sm:items-start"
                  data-confirmar="¿Anular la factura {{ $factura->numeroFactura }}? Esta acción no se puede deshacer." novalidate>
                @csrf
                <div class="flex-1">
                    <label for="motivoAnulacion" class="sr-only">Motivo de anulación</label>
                    <input id="motivoAnulacion" name="motivoAnulacion" maxlength="255" required value="{{ old('motivoAnulacion') }}"
                           placeholder="Motivo de la anulación" class="campo mt-0">
                    @error('motivoAnulacion')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="boton-peligro">Anular</button>
            </form>
        </section>
    @endif
@endsection
