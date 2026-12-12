@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
    <h1 class="text-2xl font-semibold">Mi cuenta</h1>

    <div class="mt-6 grid max-w-4xl gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data" class="tarjeta grid h-fit gap-4 p-5" novalidate>
            @csrf
            @method('PUT')
            <h2 class="text-lg font-semibold">Mis datos</h2>
            <p class="text-sm text-stone-600">Usuario: <strong>{{ $usuario->email }}</strong></p>
            @foreach ([['name', 'Nombre completo', $usuario->name, 'name'], ['telefono', 'Teléfono', $cliente->telefono, 'tel'], ['direccionEnvio', 'Dirección de envío', $cliente->direccionEnvio, 'street-address']] as [$campo, $texto, $valor, $auto])
                <div>
                    <label for="{{ $campo }}" class="etiqueta">{{ $texto }}</label>
                    <input id="{{ $campo }}" name="{{ $campo }}" value="{{ old($campo, $valor) }}" autocomplete="{{ $auto }}" class="campo">
                    @error($campo)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div class="flex items-center gap-4">
                @if ($usuario->foto)
                    <img src="{{ route('perfil.foto') }}" alt="Su imagen de perfil actual" width="80" height="80" loading="lazy" class="size-20 shrink-0 rounded-full object-cover shadow-md ring-2 ring-bosque-300">
                @else
                    <span class="grid size-20 shrink-0 place-items-center rounded-full bg-bosque-100 text-bosque-700 ring-2 ring-bosque-300"><x-heroicon-o-user-circle class="size-12" aria-hidden="true" /></span>
                @endif
                <p class="text-sm text-stone-600">Imagen actual. JPG, PNG o WebP; la imagen se recorta en círculo.</p>
            </div>
            <div>
                <label for="foto" class="etiqueta">Cambiar imagen de perfil</label>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="campo">
                @error('foto')<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
            </div>
            <div><button type="submit" class="boton-primario">Guardar datos</button></div>
        </form>

        <form method="POST" action="{{ route('perfil.contrasena') }}" class="tarjeta grid h-fit gap-4 p-5" novalidate>
            @csrf
            @method('PUT')
            <h2 class="text-lg font-semibold">Cambiar contraseña</h2>
            @foreach ([['actual', 'Contraseña actual', 'current-password'], ['password', 'Contraseña nueva', 'new-password'], ['password_confirmation', 'Repita la nueva', 'new-password']] as [$campo, $texto, $auto])
                <div>
                    <label for="{{ $campo }}" class="etiqueta">{{ $texto }}</label>
                    <input id="{{ $campo }}" name="{{ $campo }}" type="password" autocomplete="{{ $auto }}" required class="campo">
                    @error($campo)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <div><button type="submit" class="boton-secundario">Cambiar contraseña</button></div>
        </form>
    </div>
@endsection
