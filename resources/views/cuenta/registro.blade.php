@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <div class="mx-auto max-w-sm">
        <h1 class="text-2xl font-semibold tracking-tight">Crear cuenta</h1>
        <p class="mt-1 text-sm text-stone-600">Su correo será su usuario. Le enviaremos un enlace para confirmarlo.</p>

        <form method="POST" action="{{ route('registro.store') }}" enctype="multipart/form-data" class="tarjeta mt-6 space-y-4 p-6" novalidate>
            @csrf
            @foreach ([['name', 'Nombre completo', 'text', 'name'], ['email', 'Correo electrónico (usuario)', 'email', 'username'], ['password', 'Contraseña', 'password', 'new-password'], ['password_confirmation', 'Repita la contraseña', 'password', 'new-password']] as [$campo, $texto, $tipo, $auto])
                <div>
                    <label for="{{ $campo }}" class="etiqueta">{{ $texto }}</label>
                    <input id="{{ $campo }}" name="{{ $campo }}" type="{{ $tipo }}" autocomplete="{{ $auto }}" required class="campo"
                           @if ($tipo !== 'password') value="{{ old($campo) }}" @endif>
                    @error($campo)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                    @if ($campo === 'password')<p class="mt-1 text-xs text-stone-500">Mínimo 8 caracteres, con letras y números.</p>@endif
                </div>
            @endforeach
            <div>
                <label for="foto" class="etiqueta">Su imagen de perfil</label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" required class="campo">
                <p class="mt-1 text-xs text-stone-500">JPG, PNG o WebP, máximo 2 MB.</p>
                @error('foto')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="boton-primario w-full">Registrarme</button>
        </form>

        <p class="mt-4 text-center text-sm">¿Ya tiene cuenta? <a href="{{ route('login') }}" class="font-medium text-bosque-800 underline">Inicie sesión</a></p>
    </div>
@endsection
