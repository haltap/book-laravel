@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
    <x-acceso-marco activa="registro" titulo="Cree su cuenta" ancho="max-w-xl"
                    subtitulo="Su correo será su usuario y le enviaremos un enlace para confirmarlo. Los campos con * son obligatorios.">
        @if ($errors->any())
            <x-aviso tipo="error" class="mt-4">
                <p class="font-semibold">Revise {{ $errors->count() === 1 ? 'este dato' : 'estos '.$errors->count().' datos' }} antes de continuar.</p>
            </x-aviso>
        @endif

        <form method="POST" action="{{ route('registro.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-5" novalidate data-validar-cuenta>
            @csrf

            {{-- Imagen de perfil: vista previa inmediata, arrastrar y soltar, quitar o cambiar.
                 Si hubo errores en otros datos, la imagen elegida se conserva. --}}
            @php $conservada = $errors->any() && ! $errors->has('foto') && \App\Support\FotoRegistro::ruta() !== null; @endphp
            <div data-campo data-avatar>
                @if ($conservada)<input type="hidden" name="fotoGuardada" value="1" data-avatar-guardada>@endif
                <label for="foto" class="etiqueta">Imagen de perfil <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span></label>
                <div class="mt-1 flex flex-col items-center gap-4 rounded-xl border border-dashed border-bosque-400 bg-bosque-100 p-4 sm:flex-row" data-zona>
                    <div class="grid size-28 shrink-0 place-items-center overflow-hidden rounded-full border-2 border-bosque-300 bg-white text-bosque-700">
                        <img data-avatar-img alt="Vista previa de su imagen de perfil" @if ($conservada) src="{{ route('registro.foto') }}" @else hidden @endif class="size-full object-cover">
                        <x-heroicon-o-user class="size-12" data-avatar-vacio aria-hidden="true" :hidden="$conservada" />
                    </div>
                    <div class="min-w-0 flex-1 text-center sm:text-left">
                        <p data-avatar-nombre class="truncate text-sm font-medium">{{ $conservada ? 'Se conservó la imagen que eligió' : 'Arrastre su imagen aquí o elíjala' }}</p>
                        <p data-avatar-detalle class="mt-0.5 text-xs text-stone-600">JPG, PNG o WebP · máximo 2 MB · mínimo 100 × 100 px</p>
                        <div class="mt-3 flex flex-wrap justify-center gap-2 sm:justify-start">
                            <button type="button" data-avatar-elegir class="boton-secundario"><x-heroicon-o-photo class="size-4" aria-hidden="true" /><span data-avatar-texto>{{ $conservada ? 'Cambiar imagen' : 'Elegir imagen' }}</span></button>
                            <button type="button" data-avatar-quitar @unless ($conservada) hidden @endunless class="boton-secundario"><x-heroicon-o-x-mark class="size-4" aria-hidden="true" />Quitar</button>
                        </div>
                    </div>
                </div>
                <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" @unless ($conservada) required @endunless class="sr-only" aria-describedby="foto-error"
                       @if ($errors->has('foto')) aria-invalid="true" @endif>
                <p id="foto-error" data-error class="mt-1 text-sm text-red-700" @unless ($errors->has('foto')) hidden @endunless>{{ $errors->first('foto') }}</p>
            </div>

            <x-campo-acceso name="name" label="Nombre completo" icono="user" autocomplete="name" max="150" ayuda="Nombre y apellido, como aparecerá en sus facturas." />
            <x-campo-acceso name="email" label="Correo electrónico (su usuario)" type="email" icono="envelope" autocomplete="username" max="150" />

            <x-campo-acceso name="telefono" label="Teléfono" type="tel" icono="phone" autocomplete="tel" max="20" :requerido="false" ayuda="Para coordinar entregas. Solo números, espacios, + - ( )." />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-campo-acceso name="password" label="Contraseña" type="password" icono="lock-closed" autocomplete="new-password" max="72" />
                <x-campo-acceso name="password_confirmation" label="Repita la contraseña" type="password" icono="lock-closed" autocomplete="new-password" max="72" />
            </div>

            <ul data-requisitos class="grid gap-1 rounded-lg bg-bosque-50 p-3 text-xs sm:grid-cols-2" aria-label="Requisitos de la contraseña">
                @foreach (['len' => 'Al menos 10 caracteres', 'may' => 'Una letra mayúscula', 'min' => 'Una letra minúscula', 'num' => 'Un número'] as $clave => $texto)
                    <li data-req="{{ $clave }}" class="flex items-center gap-1.5 text-stone-600 data-[ok]:font-medium data-[ok]:text-bosque-800">
                        <x-heroicon-o-minus-circle class="size-4" data-req-no aria-hidden="true" />
                        <x-heroicon-s-check-circle class="size-4" data-req-si hidden aria-hidden="true" />
                        {{ $texto }}
                    </li>
                @endforeach
            </ul>

            <button type="submit" class="boton-primario w-full justify-center py-2.5">Crear mi cuenta</button>
        </form>
    </x-acceso-marco>
    <p class="mt-4 text-center text-sm"><a href="{{ route('tienda.index') }}" class="text-stone-600 underline">Seguir viendo el catálogo sin cuenta</a></p>
@endsection
