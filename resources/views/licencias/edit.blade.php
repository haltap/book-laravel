@extends('layouts.app')

@section('title', "Avance de {$licencia->codigoLicencia}")

@section('content')
    <nav class="text-sm text-stone-600">
        <a href="{{ \App\Support\Listado::url('licencias') }}" class="hover:underline">Licencias de lectura</a> /
        <a href="{{ route('licencias.show', $licencia->licenciaLecturaId) }}" class="hover:underline">{{ $licencia->codigoLicencia }}</a> /
    </nav>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight">Registrar avance de lectura</h1>
    <p class="mt-1 text-sm text-stone-600">{{ $licencia->libro->titulo }} · {{ $licencia->cliente->nombreCompleto }}</p>

    <form method="POST" action="{{ route('licencias.update', $licencia->licenciaLecturaId) }}" class="tarjeta mt-6 grid gap-4 p-5 sm:grid-cols-2" novalidate>
        @csrf
        @method('PUT')
        @include('licencias._avance')
        <div class="flex flex-wrap gap-2 sm:col-span-2">
            <button type="submit" class="boton-primario">Guardar avance</button>
            <a href="{{ route('licencias.show', $licencia->licenciaLecturaId) }}" class="boton-secundario">Cancelar</a>
        </div>
    </form>
@endsection
