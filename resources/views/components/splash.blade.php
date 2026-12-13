{{--
    Animación de bienvenida B.O.O.K. (solo en el login, una vez por sesión del navegador).

    Las letras, los puntos y el fundido son solo CSS: sin JavaScript la bienvenida
    igual se ve y se oculta sola. El personaje (Folio, un libro de tapa dura) lo mueve
    resources/js/splash.js midiendo dónde quedó cada letra, así funciona en
    cualquier tamaño de pantalla. El script corto de abajo la omite si ya se vio
    y permite saltarla con un clic o una tecla.
--}}
@php
    // Portadas reales del catálogo (una por saga), recortadas como si fueran paneles de manga.
    $paneles = \App\Models\Libro::whereNotNull('rutaPortada')->whereNotNull('saga')->inRandomOrder()->get()
        ->unique('saga')->take(14)
        ->map(fn ($libro) => \App\Support\PanelPortada::de($libro))->filter()->values();
    $alturas = [30, 22, 36, 26, 32, 24];
@endphp
<div id="splash" class="splash" aria-hidden="true">
    {{-- Fondo: collage de paneles en blanco y negro que suben y bajan sin parar (solo CSS). --}}
    @if ($paneles->isNotEmpty())
        {{-- Cada imagen se define una sola vez; los paneles la reutilizan por su clase. --}}
        <style>
            @foreach ($paneles as $n => $imagen)
                .splash-p{{ $n }} { background-image: url('{{ $imagen }}'); }
            @endforeach
        </style>
        <div class="splash-paneles">
            @for ($c = 0; $c < 7; $c++)
                <div class="splash-columna" style="--dur: {{ number_format(5.5 + ($c % 4) * 1.6, 1) }}s; --sentido: {{ $c % 2 ? 'reverse' : 'normal' }}">
                    @for ($copia = 0; $copia < 2; $copia++)
                        @for ($k = 0; $k < 5; $k++)
                            <span class="splash-panel splash-p{{ ($c * 5 + $k) % $paneles->count() }}"
                                  style="--h: {{ $alturas[($c + $k) % 6] }}; background-size: cover; background-position: {{ ($c * 29 + $k * 41) % 100 }}% {{ ($c * 17 + $k * 53) % 100 }}%"></span>
                        @endfor
                    @endfor
                </div>
            @endfor
        </div>
        <div class="splash-tramas"></div>
    @endif
    <div class="splash-foco"></div>
    <div class="splash-escena">
        <div class="splash-palabra" data-splash-palabra>
            <span class="splash-letra" style="--i: 0" data-splash-letra>B</span>
            <span class="splash-punto" style="--i: 1" data-splash-punto></span>
            <span class="splash-letra splash-o" style="--i: 2; --retraso-llenado: 0.7s" data-splash-letra></span>
            <span class="splash-punto" style="--i: 3" data-splash-punto></span>
            <span class="splash-letra splash-o" style="--i: 4; --retraso-llenado: 0.9s" data-splash-letra></span>
            <span class="splash-punto" style="--i: 5" data-splash-punto></span>
            <span class="splash-letra" style="--i: 6" data-splash-letra>K</span>
            <span class="splash-punto" style="--i: 7" data-splash-punto></span>

            {{-- Sombra en el suelo y personaje: los posiciona splash.js. --}}
            <span class="splash-sombra" data-splash-sombra></span>
            <span class="splash-personaje" data-splash-personaje>
                <svg class="splash-cuerpo" data-splash-cuerpo viewBox="0 -4 60 96" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="splash-tapa" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#c19e80" />
                            <stop offset="1" stop-color="#7D5A3C" />
                        </linearGradient>
                    </defs>
                    {{-- Piernas delgadas y zapatos. --}}
                    <g class="splash-pierna"><path d="M24 69 V84" stroke="#1F3A26" stroke-width="3.2" stroke-linecap="round" /><path d="M24 84.5 h-6.5 a3 3 0 0 1 0 -3.6 H24" fill="#1F3A26" /></g>
                    <g class="splash-pierna"><path d="M37 69 V84" stroke="#1F3A26" stroke-width="3.2" stroke-linecap="round" /><path d="M37 84.5 h6.5 a3 3 0 0 0 0 -3.6 H37" fill="#1F3A26" /></g>
                    {{-- Brazos. --}}
                    <path class="splash-brazo splash-brazo-izq" d="M7 37 Q2 44 3 52" fill="none" stroke="#1F3A26" stroke-width="3" stroke-linecap="round" />
                    <g class="splash-brazo splash-brazo-der">
                        <path d="M51 37 Q57 44 56 52" fill="none" stroke="#1F3A26" stroke-width="3" stroke-linecap="round" />
                        {{-- Bastón de baile: caña de madera con empuñadura dorada curva. --}}
                        <path d="M56 49 L59.5 89" stroke="#5c4129" stroke-width="2.6" stroke-linecap="round" />
                        <path d="M56 49 C56 41 49 41 49.5 47" fill="none" stroke="#D1B766" stroke-width="2.8" stroke-linecap="round" />
                        <circle cx="59.5" cy="89" r="1.6" fill="#1F3A26" />
                    </g>
                    {{-- Hojas, tapa dura, lomo y detalles dorados. --}}
                    <rect x="11" y="3" width="42" height="67" rx="3" fill="#f7efe2" stroke="#1F3A26" stroke-width="2.4" />
                    <path d="M49 9 V64 M45.5 7.5 V65.5" stroke="#e2d3bd" stroke-width="1.4" />
                    <path class="splash-separador" d="M43 68 V79 l2.6 -2.4 l2.6 2.4 V68" fill="#A7C957" />
                    <rect x="5" y="1" width="43" height="68" rx="4" fill="url(#splash-tapa)" stroke="#1F3A26" stroke-width="2.4" />
                    <rect x="5" y="1" width="8" height="68" rx="3" fill="#5c4129" />
                    <path d="M16 9 H43 M16 61 H43" stroke="#A7C957" stroke-width="1.5" />
                    <rect x="21" y="50" width="17" height="3.4" rx="1.2" fill="#A7C957" opacity=".9" />
                    {{-- Cara: ojos ovalados con párpado, cejas y boca discreta. --}}
                    <g class="splash-ojos">
                        <ellipse cx="23" cy="30" rx="4.6" ry="5.6" fill="#fff" />
                        <ellipse cx="37" cy="30" rx="4.6" ry="5.6" fill="#fff" />
                        <g data-splash-pupilas>
                            <ellipse cx="24" cy="31" rx="2.3" ry="2.9" fill="#1F3A26" />
                            <ellipse cx="38" cy="31" rx="2.3" ry="2.9" fill="#1F3A26" />
                        </g>
                        <path d="M18 27 Q23 23.6 28 27 M32 27 Q37 23.6 42 27" fill="#7D5A3C" stroke="#1F3A26" stroke-width="1.6" stroke-linecap="round" />
                    </g>
                    <path class="splash-cejas" d="M18.5 20.5 L27 19.5 M33 19.5 L41.5 20.5" stroke="#1F3A26" stroke-width="2" stroke-linecap="round" />
                    <path d="M27.5 41 Q30.5 43 33.5 41" fill="none" stroke="#1F3A26" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </span>
        </div>
        <div class="splash-subrayado"></div>
    </div>

</div>
<script>
    (function () {
        var splash = document.getElementById('splash');
        var raiz = document.documentElement;
        // El campo de correo se enfoca al terminar la intro: así el gestor de contraseñas no se abre sobre la animación.
        function enfocar() {
            var campo = document.querySelector('[data-enfocar-tras-splash]');
            if (campo) campo.focus({ preventScroll: true });
        }
        try {
            if (sessionStorage.getItem('book-splash') === 'visto') {
                splash.remove();
                raiz.classList.remove('con-splash');
                enfocar();
                return;
            }
            sessionStorage.setItem('book-splash', 'visto');
        } catch (e) { /* almacenamiento bloqueado: se muestra igual */ }

        // Referencia de tiempo para que el personaje vaya sincronizado con el CSS.
        window.splashInicio = performance.now();

        function saltar() {
            splash.classList.add('splash-saltar');
            raiz.classList.add('splash-saltado');
            window.removeEventListener('keydown', saltar);
        }
        splash.addEventListener('click', saltar);
        window.addEventListener('keydown', saltar);
        splash.addEventListener('animationend', function (e) {
            if (e.target === splash) { splash.remove(); enfocar(); }
        });
    })();
</script>
