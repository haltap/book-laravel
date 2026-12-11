@extends('layouts.app')

@section('title', 'Confirme su correo')

@section('content')
    <div class="tarjeta mx-auto max-w-md p-6 text-center">
        <h1 class="text-xl font-semibold">Confirme su correo</h1>
        <p class="mt-2 text-sm text-stone-600">Abra el enlace que enviamos a <strong>{{ auth()->user()->email }}</strong>. Hasta entonces puede ver el catálogo, pero no comprar.</p>
        <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
            @csrf
            <button type="submit" class="boton-secundario">Reenviar correo</button>
        </form>
    </div>
@endsection
