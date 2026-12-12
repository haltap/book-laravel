{{--
    Campo de los formularios de acceso (login y registro): etiqueta con indicador de obligatorio,
    icono, ayuda breve y mensaje de error junto al campo. Los contraseña llevan «mostrar/ocultar».
    resources/js/cuenta-formularios.js lo valida en el navegador; el servidor valida siempre.
--}}
@props(['name', 'label', 'type' => 'text', 'autocomplete' => null, 'requerido' => true, 'ayuda' => null, 'icono' => null, 'valor' => null, 'enfocar' => false, 'max' => null])
@php
    $error = $errors->first($name);
    $describe = trim(($ayuda ? "{$name}-ayuda " : '')."{$name}-error");
@endphp
<div data-campo>
    <label for="{{ $name }}" class="etiqueta">
        {{ $label }}
        @if ($requerido)<span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">(obligatorio)</span>@else<span class="font-normal text-stone-600">(opcional)</span>@endif
    </label>
    <div class="relative">
        @if ($icono)<x-dynamic-component :component="'heroicon-o-'.$icono" class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-bosque-600" aria-hidden="true" />@endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password') value="{{ $valor ?? old($name) }}" @endif
               @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif @if ($requerido) required @endif @if ($enfocar) autofocus @endif {{ $attributes }}
               @if ($max) maxlength="{{ $max }}" @endif @if ($type === 'email') inputmode="email" autocapitalize="none" spellcheck="false" @endif
               aria-describedby="{{ $describe }}" @if ($error) aria-invalid="true" @endif
               class="campo {{ $icono ? 'pl-10' : '' }} {{ $type === 'password' ? 'pr-12' : '' }}">
        @if ($type === 'password')
            <button type="button" data-ver-contrasena aria-controls="{{ $name }}" aria-pressed="false" aria-label="Mostrar contraseña"
                    class="boton-icono absolute right-1 top-1/2 -translate-y-1/2">
                <x-heroicon-o-eye class="size-5" data-icono-ver aria-hidden="true" />
                <x-heroicon-o-eye-slash class="size-5" data-icono-ocultar hidden aria-hidden="true" />
            </button>
        @endif
    </div>
    @if ($ayuda)<p id="{{ $name }}-ayuda" class="mt-1 text-xs text-stone-600">{{ $ayuda }}</p>@endif
    <p id="{{ $name }}-error" data-error class="mt-1 text-sm text-red-700" @unless ($error) hidden @endunless>{{ $error }}</p>
</div>
