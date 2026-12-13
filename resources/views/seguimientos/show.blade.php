@extends('layouts.app')

@php
    $enEspera = $seguimiento->tipo->codigo === 'EN_ESPERA';
    $puedeAvisar = $enEspera && $seguimiento->estadoNotificacion->codigo === 'PENDIENTE' && $seguimiento->libro->existenciasFisicas > 0;
@endphp

@section('title', "Solicitud {$seguimiento->codigoSolicitud}")

@section('content')
    <nav class="text-sm text-stone-600"><a href="{{ \App\Support\Listado::url('seguimientos') }}" class="hover:underline">Favoritos y lista de deseados</a> /</nav>
    <div class="mt-1 flex flex-wrap items-center justify-between gap-3">
        <h1 class="flex flex-wrap items-center gap-3 text-2xl font-semibold tracking-tight">
            Solicitud {{ $seguimiento->codigoSolicitud }} <x-estado-notificacion :estado="$seguimiento->estadoNotificacion" />
        </h1>
        <div class="flex flex-wrap gap-2">
            @if ($puedeAvisar)
                <form method="POST" action="{{ route('seguimientos.avisar', $seguimiento->seguimientoLibroId) }}"
                      data-confirmar="¿Enviar el aviso de disponibilidad a {{ $seguimiento->cliente->correo }}?">
                    @csrf
                    <button type="submit" class="boton-primario">Avisar ahora</button>
                </form>
            @endif
            <a href="{{ route('seguimientos.edit', $seguimiento->seguimientoLibroId) }}" class="boton-secundario">Cambiar tipo</a>
            <form method="POST" action="{{ route('seguimientos.destroy', $seguimiento->seguimientoLibroId) }}"
                  data-confirmar="¿Quitar «{{ $seguimiento->libro->titulo }}» de {{ $enEspera ? 'la lista de deseados' : 'los favoritos' }} de {{ $seguimiento->cliente->nombreCompleto }}?">
                @csrf
                @method('DELETE')
                <button type="submit" class="boton-peligro">Eliminar</button>
            </form>
        </div>
    </div>

    @if ($enEspera && $seguimiento->estadoNotificacion->codigo === 'PENDIENTE' && ! $puedeAvisar)
        <p class="mt-4 rounded-md border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900">
            El libro sigue agotado. Se enviará el correo automáticamente al confirmar una
            <a href="{{ route('reposiciones.index', ['q' => $seguimiento->libro->isbn]) }}" class="font-medium underline">reposición</a> de este libro.
        </p>
    @endif

    <dl class="tarjeta mt-6 grid gap-4 p-5 text-sm sm:grid-cols-2 lg:grid-cols-4">
        <div class="sm:col-span-2"><dt class="text-stone-500">Libro</dt><dd class="font-medium">{{ $seguimiento->libro->titulo }} <span class="font-mono text-xs text-stone-500">{{ $seguimiento->libro->isbn }}</span></dd></div>
        <div><dt class="text-stone-500">Tipo</dt><dd class="font-medium"><x-tipo-seguimiento :tipo="$seguimiento->tipo" /></dd></div>
        <div><dt class="text-stone-500">Existencias</dt><dd class="font-medium tabular-nums">{{ $seguimiento->libro->formato->permiteFisico ? $seguimiento->libro->existenciasFisicas : 'Solo digital' }}</dd></div>
        <div class="sm:col-span-2"><dt class="text-stone-500">Cliente</dt><dd class="font-medium">{{ $seguimiento->cliente->nombreCompleto }} <span class="text-xs text-stone-500">{{ $seguimiento->cliente->correo }}</span></dd></div>
        <div><dt class="text-stone-500">Registro</dt><dd class="font-medium">{{ $seguimiento->fechaRegistro->format('d/m/Y H:i') }}</dd></div>
        <div><dt class="text-stone-500">Correo enviado</dt><dd class="font-medium">{{ $seguimiento->fechaEnvioCorreo?->format('d/m/Y H:i') ?? '—' }}</dd></div>
    </dl>
@endsection
