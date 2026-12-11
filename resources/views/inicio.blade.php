@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
    <h1 class="text-2xl font-semibold tracking-tight">Bienvenido, {{ auth()->user()->name }}</h1>
    <p class="mt-2 text-stone-600">
        Sesión iniciada en {{ config('app.name') }}. Los módulos del sistema aparecerán aquí a medida que se implementen.
    </p>
@endsection
