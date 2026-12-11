@extends('layouts.app')

@section('title', 'Recuperar contraseña')

@section('content')
    <div class="mx-auto max-w-sm">
        <h1 class="text-2xl font-semibold">¿Olvidó su contraseña?</h1>
        <p class="mt-1 text-sm text-stone-600">Escriba su correo y le enviaremos un enlace para elegir una nueva.</p>
        <form method="POST" action="{{ route('password.email') }}" class="tarjeta mt-6 space-y-4 p-6" novalidate>
            @csrf
            <div>
                <label for="email" class="etiqueta">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="campo">
                @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="boton-primario w-full">Enviar enlace</button>
        </form>
        <p class="mt-4 text-center text-sm"><a href="{{ route('login') }}" class="text-bosque-800 underline">Volver al inicio de sesión</a></p>
    </div>
@endsection
