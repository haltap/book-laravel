{{-- Selector Claro / Oscuro. El estado lo gestiona resources/js/tema.js (aria-pressed = modo oscuro activo). --}}
<button type="button" data-tema-alternar aria-pressed="false" title="Cambiar entre modo claro y oscuro" {{ $attributes->class(['boton-icono']) }}>
    <x-heroicon-o-moon class="size-6 dark:hidden" aria-hidden="true" />
    <x-heroicon-o-sun class="hidden size-6 dark:block" aria-hidden="true" />
    <span class="sr-only">Modo oscuro</span>
</button>
