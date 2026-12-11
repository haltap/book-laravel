@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('clase-html', 'con-splash')

@section('content')
    <x-splash />

    <div class="entrada-login mx-auto mt-12 max-w-sm">
        <h1 class="text-2xl font-semibold tracking-tight">{{ config('app.name') }}</h1>
        <p class="mt-1 text-sm text-stone-600">Biblioteca Online de Obras y Kiosco Digital</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5 rounded-lg border border-stone-200 bg-white p-6 shadow-sm" novalidate>
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">Correo electrónico</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="mt-1 block w-full rounded-md border border-stone-300 px-3 py-2 focus:border-bosque-600 focus:outline-none focus:ring-2 focus:ring-bosque-600/30">
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Contraseña</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                       class="mt-1 block w-full rounded-md border border-stone-300 px-3 py-2 focus:border-bosque-600 focus:outline-none focus:ring-2 focus:ring-bosque-600/30">
                @error('password')
                    <p id="password-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1" class="rounded border-stone-300">
                Recordarme
            </label>

            <button type="submit"
                    class="w-full rounded-md bg-bosque-700 px-4 py-2 font-medium text-white hover:bg-bosque-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-bosque-600 focus-visible:ring-offset-2">
                Iniciar sesión
            </button>
        </form>

        <p class="mt-4 text-center text-sm"><a href="{{ route('password.request') }}" class="text-bosque-800 underline">¿Olvidó su contraseña?</a></p>
        <p class="mt-2 text-center text-sm">¿No tiene cuenta? <a href="{{ route('registro') }}" class="font-medium text-bosque-800 underline">Regístrese</a></p>
        <p class="mt-2 text-center text-sm"><a href="{{ route('tienda.index') }}" class="text-stone-600 underline">Seguir viendo el catálogo sin cuenta</a></p>
    </div>
@endsection
