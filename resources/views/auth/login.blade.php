@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('clase-html', 'con-splash')

@section('content')
    <x-splash />

    <div class="entrada-login mt-4">
        <x-acceso-marco activa="login" titulo="Bienvenido de nuevo" subtitulo="Ingrese con su correo y su contraseña. Los campos con * son obligatorios.">
            @if ($errors->has('email') && ! $errors->has('password'))
                {{-- El mensaje también aparece junto al campo; este resumen lo anuncia a lectores de pantalla. --}}
                <p class="sr-only" role="alert">{{ $errors->first('email') }}</p>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate data-validar-cuenta>
                @csrf
                <x-campo-acceso name="email" label="Correo electrónico" type="email" icono="envelope" autocomplete="username" :enfocar="false" data-enfocar-tras-splash max="255" />
                <x-campo-acceso name="password" label="Contraseña" type="password" icono="lock-closed" autocomplete="current-password" max="255" />

                <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-stone-400 text-bosque-700">
                        Recordarme
                    </label>
                    <a href="{{ route('password.request') }}" class="font-medium text-bosque-800 underline">¿Olvidó su contraseña?</a>
                </div>

                <button type="submit" class="boton-primario w-full justify-center py-2.5">Iniciar sesión</button>
            </form>
        </x-acceso-marco>

        <p class="mt-4 text-center text-sm"><a href="{{ route('tienda.index') }}" class="text-stone-600 underline">Seguir viendo el catálogo sin cuenta</a></p>
    </div>
@endsection
