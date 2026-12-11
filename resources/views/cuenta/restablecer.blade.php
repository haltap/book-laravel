@extends('layouts.app')

@section('title', 'Contraseña nueva')

@section('content')
    <div class="mx-auto max-w-sm">
        <h1 class="text-2xl font-semibold">Elija una contraseña nueva</h1>
        <form method="POST" action="{{ route('password.update') }}" class="tarjeta mt-6 space-y-4 p-6" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="etiqueta">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="username" class="campo">
                @error('email')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password" class="etiqueta">Contraseña nueva</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="campo">
                <p class="mt-1 text-xs text-stone-600">Mínimo 8 caracteres, con letras y números.</p>
                @error('password')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="etiqueta">Repita la contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="campo">
            </div>
            <button type="submit" class="boton-primario w-full">Cambiar contraseña</button>
        </form>
    </div>
@endsection
