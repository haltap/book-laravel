@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
    <div class="mx-auto max-w-4xl">
        <header class="text-center">
            <h1 class="text-3xl font-semibold">Mi cuenta</h1>
            <p class="mt-1 text-sm text-stone-600">Actualice sus datos de envío, su imagen y su contraseña.</p>
        </header>

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,1fr)]">
            <form method="POST" action="{{ route('perfil.update') }}" enctype="multipart/form-data" class="tarjeta overflow-hidden" novalidate data-validar-cuenta aria-labelledby="t-datos">
                @csrf
                @method('PUT')

                {{-- Encabezado: imagen actual (o la vista previa de la nueva), nombre y correo. --}}
                <div data-campo data-avatar class="border-b border-bosque-200 bg-bosque-50 p-5 sm:p-6">
                    <div class="flex flex-col items-center gap-4 rounded-xl text-center sm:flex-row sm:text-left" data-zona>
                        <div class="grid size-24 shrink-0 place-items-center overflow-hidden rounded-full border-4 border-white bg-bosque-100 text-bosque-700 shadow-md ring-2 ring-bosque-300">
                            <img data-avatar-img alt="Vista previa de la nueva imagen" hidden class="size-full object-cover">
                            @if ($usuario->foto)
                                <img src="{{ route('perfil.foto') }}" alt="Su imagen de perfil actual" width="96" height="96" class="size-full object-cover" data-avatar-vacio>
                            @else
                                <x-heroicon-o-user class="size-12" data-avatar-vacio aria-hidden="true" />
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 id="t-datos" class="text-xl font-semibold">Mis datos</h2>
                            <p class="truncate text-sm text-stone-600">Usuario: <strong class="text-tinta">{{ $usuario->email }}</strong></p>
                            <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                                <button type="button" data-avatar-elegir class="boton-secundario"><x-heroicon-o-photo class="size-4" aria-hidden="true" /><span data-avatar-texto>Cambiar imagen</span></button>
                                <button type="button" data-avatar-quitar hidden class="boton-secundario"><x-heroicon-o-x-mark class="size-4" aria-hidden="true" />Descartar</button>
                            </div>
                        </div>
                    </div>
                    <p data-avatar-nombre class="mt-3 truncate text-center text-xs font-medium sm:text-left">Imagen actual. También puede arrastrar una nueva aquí.</p>
                    <p data-avatar-detalle class="text-center text-xs text-stone-600 sm:text-left">JPG, PNG o WebP · máximo 2 MB · se recorta en círculo</p>
                    <label for="foto" class="sr-only">Cambiar imagen de perfil</label>
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" aria-describedby="foto-error" tabindex="-1">
                    <p id="foto-error" data-error class="mt-1 text-sm text-red-700" @unless ($errors->has('foto')) hidden @endunless>{{ $errors->first('foto') }}</p>
                </div>

                <div class="grid gap-4 p-5 sm:p-6">
                    <x-campo-acceso name="name" label="Nombre completo" icono="user" autocomplete="name" max="150" :valor="old('name', $usuario->name)" />
                    <x-campo-acceso name="telefono" label="Teléfono" type="tel" icono="phone" autocomplete="tel" max="20" :requerido="false" :valor="old('telefono', $cliente->telefono)" ayuda="Para coordinar entregas." />
                    <x-campo-acceso name="direccionEnvio" label="Dirección de envío" icono="map-pin" autocomplete="street-address" max="255" :requerido="false" :valor="old('direccionEnvio', $cliente->direccionEnvio)" />
                    <button type="submit" class="boton-primario w-full justify-center py-2.5"><x-heroicon-o-check class="size-4" aria-hidden="true" />Guardar datos</button>
                </div>
            </form>

            <form method="POST" action="{{ route('perfil.contrasena') }}" class="tarjeta overflow-hidden" novalidate data-validar-cuenta aria-labelledby="t-clave">
                @csrf
                @method('PUT')
                <div class="flex items-center gap-3 border-b border-bosque-200 bg-bosque-50 p-5 sm:p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-bosque-100 text-bosque-800"><x-heroicon-o-shield-check class="size-6" aria-hidden="true" /></span>
                    <div>
                        <h2 id="t-clave" class="text-xl font-semibold">Cambiar contraseña</h2>
                        <p class="text-sm text-stone-600">Proteja su cuenta con una clave segura.</p>
                    </div>
                </div>

                <div class="grid gap-4 p-5 sm:p-6">
                    <x-campo-acceso name="actual" label="Contraseña actual" type="password" icono="key" autocomplete="current-password" max="72" />
                    <x-campo-acceso name="password" label="Contraseña nueva" type="password" icono="lock-closed" autocomplete="new-password" max="72" />
                    <x-campo-acceso name="password_confirmation" label="Repita la nueva" type="password" icono="lock-closed" autocomplete="new-password" max="72" />

                    <ul data-requisitos class="grid gap-1 rounded-lg bg-bosque-50 p-3 text-xs sm:grid-cols-2" aria-label="Requisitos de la contraseña">
                        @foreach (['len' => 'Al menos 10 caracteres', 'may' => 'Una letra mayúscula', 'min' => 'Una letra minúscula', 'num' => 'Un número'] as $clave => $texto)
                            <li data-req="{{ $clave }}" class="flex items-center gap-1.5 text-stone-600 data-[ok]:font-medium data-[ok]:text-bosque-800">
                                <x-heroicon-o-minus-circle class="size-4" data-req-no aria-hidden="true" />
                                <x-heroicon-s-check-circle class="size-4" data-req-si hidden aria-hidden="true" />
                                {{ $texto }}
                            </li>
                        @endforeach
                    </ul>

                    <button type="submit" class="boton-secundario w-full justify-center py-2.5"><x-heroicon-o-lock-closed class="size-4" aria-hidden="true" />Cambiar contraseña</button>
                </div>
            </form>
        </div>
    </div>
@endsection
