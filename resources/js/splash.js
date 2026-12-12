// Coreografía de Folio, el libro de la bienvenida B.O.O.K.
//
// Cada tramo es una acción distinta para que no se sienta repetitivo:
//   1. entra caminando y se detiene a mirar la palabra
//   2. de un salto sube a la B y camina por encima hasta el borde
//   3. se asoma, da una voltereta y cae sobre la primera O, donde hace equilibrio
//   4. pega un salto largo por encima de la segunda O hasta la K
//   5. sobre la K baila con su bastón (hops, giros y brazos al ritmo de «¡Ex-ca-li-bur!»)
//   6. se desliza por la pierna de la K, salta el último punto y hace una reverencia
// Mientras tanto, las dos O son ojos que lo siguen; al final miran al público y
// una de ellas guiña. Las posiciones se miden en la página (cualquier pantalla).
// Usa la Web Animations API, sin librerías.

const D = 1.6; // s que dura el baile sobre la K
const T_FIN = 6.0 + D; // coincide con el fundido de .splash en app.css
const p = (t) => t + D; // momentos que ocurren después del baile

export function iniciarSplash(splash) {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const $ = (s) => splash.querySelector(s);
    const palabra = $('[data-splash-palabra]');
    const personaje = $('[data-splash-personaje]');
    const cuerpo = $('[data-splash-cuerpo]');
    const sombra = $('[data-splash-sombra]');
    const pupilas = $('[data-splash-pupilas]');
    const [letraB, ojo1, ojo2, letraK] = splash.querySelectorAll('[data-splash-letra]');
    const puntos = [...splash.querySelectorAll('[data-splash-punto]')];
    const [piernaIzq, piernaDer] = splash.querySelectorAll('.splash-pierna');
    const [brazoIzq, brazoDer] = splash.querySelectorAll('.splash-brazo');
    if (!palabra || !personaje || !letraK) return;

    // El CSS empezó un poco antes que este módulo: se descuenta ese desfase.
    const desfase = (performance.now() - (window.splashInicio ?? performance.now())) / 1000;
    const ms = (t) => Math.max(0, (t - desfase) * 1000);
    const enPx = parseFloat(getComputedStyle(palabra).fontSize);

    // Medidas en px relativas a la palabra (offset* ignora transformaciones del CSS).
    const W = personaje.offsetWidth;
    const H = personaje.offsetHeight;
    const techo = ojo1.offsetTop;
    const suelo = ojo1.offsetTop + ojo1.offsetHeight;
    const izq = (el) => el.offsetLeft;
    const der = (el) => el.offsetLeft + el.offsetWidth;
    const centro = (el) => el.offsetLeft + el.offsetWidth / 2;
    const ultimo = puntos[puntos.length - 1];

    // ---- Trayectoria: [t, x, y (pies), giro en grados, easing del tramo siguiente]
    const subir = 'cubic-bezier(.25,.7,.45,1)';
    const caer = 'cubic-bezier(.55,0,.75,.3)';
    // Baile sobre la K: ocho pasos de 0.2 s; salta de lado a lado y da un giro al final.
    const kx = centro(letraK);
    const pasosBaile = Array.from({ length: 8 }, (_, i) => [
        4.58 + i * 0.2,
        kx + (i % 2 ? 1 : -1) * W * 0.5,
        i % 2 ? techo - H * 0.34 : techo,
        i < 4 ? 360 : i === 4 ? 540 : 720,
        i % 2 ? caer : subir,
    ]);
    const ruta = [
        [0.9, izq(letraB) - W * 3.2, suelo, 0],
        [1.7, izq(letraB) - W * 0.85, suelo, 0], // camina
        [2.05, izq(letraB) - W * 0.85, suelo, 0, subir], // mira hacia arriba y se prepara
        [2.24, izq(letraB) + W * 0.1, techo - H * 0.95, 0, caer],
        [2.42, izq(letraB) + letraB.offsetWidth * 0.3, techo, 0], // sobre la B
        [2.52, izq(letraB) + letraB.offsetWidth * 0.42, techo - H * 0.28, 0, caer], // pasitos de baile por encima
        [2.62, izq(letraB) + letraB.offsetWidth * 0.55, techo, 0, subir],
        [2.74, izq(letraB) + letraB.offsetWidth * 0.68, techo - H * 0.28, 0, caer],
        [2.9, der(letraB) - W * 0.3, techo, 0],
        [3.1, der(letraB) - W * 0.3, techo, 0, subir], // se asoma
        [3.3, (der(letraB) + centro(ojo1)) / 2, techo - H * 1.15, 180, caer], // voltereta
        [3.5, centro(ojo1), techo, 360], // sobre la primera O
        [3.85, centro(ojo1), techo, 360, subir], // equilibrio
        [4.12, centro(ojo2), techo - H * 1.35, 360, caer], // salto largo sobre la otra O
        [4.42, centro(letraK) - W * 0.1, techo, 360], // sobre la K
        ...pasosBaile, // baila sobre la K
        [p(4.58), centro(letraK) - W * 0.1, techo, 720, 'cubic-bezier(.4,0,.9,.6)'],
        [p(4.92), izq(ultimo) - W * 0.35, suelo, 720, subir], // se desliza por la K
        [p(5.06), der(ultimo) + W * 0.15, suelo - H * 0.45, 720, caer], // salta el punto
        [p(5.22), der(ultimo) + W * 0.8, suelo, 720],
        [T_FIN, der(ultimo) + W * 0.8, suelo, 720],
    ];
    const T0 = ruta[0][0];
    const off = (t) => (t - T0) / (T_FIN - T0);
    const tiempo = { duration: (T_FIN - T0) * 1000, delay: ms(T0), fill: 'both' };

    personaje.animate(
        ruta.map(([t, x, y, giro, easing]) => ({
            offset: off(t),
            easing: easing ?? 'linear',
            transform: `translate(${x - W / 2}px, ${y - H}px) rotate(${giro}deg)`,
            opacity: t === T0 ? 0 : 1,
        })),
        tiempo,
    );

    // Sombra en el suelo: más chica y tenue cuanto más alto va.
    sombra.animate(
        ruta.map(([t, x, y, , easing]) => {
            const alto = Math.min(1, (suelo - y) / (H * 2));
            const sobre = y < suelo - 1 ? y : suelo; // sobre una letra, la sombra queda en la letra
            return {
                offset: off(t),
                easing: easing ?? 'linear',
                transform: `translate(${x - sombra.offsetWidth / 2}px, ${sobre - sombra.offsetHeight / 2}px) scale(${1 - alto * 0.5})`,
                opacity: t === T0 ? 0 : 0.32 - alto * 0.14,
            };
        }),
        tiempo,
    );

    // ---- Cuerpo: [t, escalaX, escalaY, inclinación]
    const posturasBaile = Array.from({ length: 8 }, (_, i) => (i % 2
        ? [4.58 + i * 0.2, 0.9, 1.12, i % 4 === 1 ? -10 : 10] // en el aire
        : [4.58 + i * 0.2, 1.16, 0.84, i % 4 === 0 ? 10 : -10])); // al caer
    const posturas = [[0.9, 1, 1, 0]];
    for (let t = 0.98, paso = 0; t < 1.68; t += 0.1, paso++) posturas.push([t, 1, paso % 2 ? 1 : 0.97, paso % 2 ? -2 : 2]);
    posturas.push(
        [1.7, 1, 1, 0], [1.8, 1, 1.03, -6], // mira hacia arriba
        [1.95, 1.12, 0.84, 0], [2.05, 1.14, 0.8, 0], // se agacha
        [2.1, 0.88, 1.16, 4], [2.38, 0.92, 1.1, 0], [2.42, 1.2, 0.78, 0], [2.52, 1, 1, 0], // salto y caída
    );
    for (let t = 2.6, paso = 0; t < 2.88; t += 0.09, paso++) posturas.push([t, 1, paso % 2 ? 1 : 0.97, paso % 2 ? -2 : 2]);
    posturas.push(
        [2.9, 1, 1, 0], [3.0, 1, 1, 14], [3.06, 1.1, 0.86, 10], // se asoma al borde
        [3.12, 0.9, 1.12, 0], [3.46, 0.92, 1.1, 0], [3.5, 1.2, 0.8, 0], // voltereta
        [3.58, 1, 1, -12], [3.66, 1, 1, 10], [3.74, 1, 1, -6], [3.8, 1.12, 0.84, 0], // equilibrio y se agacha
        [3.87, 0.86, 1.18, 6], [4.38, 0.9, 1.12, -4], [4.42, 1.22, 0.76, 0], [4.52, 1, 1, 0], // salto largo
        ...posturasBaile,
        [p(4.6), 1, 1, -28], [p(4.9), 1, 1, -28], [p(4.94), 1.12, 0.86, 0], // se desliza recostado
        [p(4.98), 0.9, 1.12, 6], [p(5.2), 0.92, 1.1, 0], [p(5.22), 1.16, 0.82, 0], [p(5.32), 1, 1, 0], // salta el punto
        [p(5.42), 1.02, 0.94, 18], [p(5.6), 1.02, 0.94, 18], [p(5.72), 1, 1, 0], // reverencia
        [T_FIN, 1, 1, 0],
    );
    cuerpo.animate(
        posturas.map(([t, sx, sy, r]) => ({ offset: off(t), transform: `rotate(${r}deg) scale(${sx}, ${sy})` })),
        tiempo,
    );

    // ---- Piernas y brazos según la acción.
    const pierna = (el, signo) => el.animate(
        [
            [0.9, 0], ...Array.from({ length: 8 }, (_, i) => [1.0 + i * 0.09, (i % 2 ? -20 : 20) * signo]), [1.7, 0],
            [2.1, -12 * signo], [2.38, 0],
            ...Array.from({ length: 3 }, (_, i) => [2.55 + i * 0.11, (i % 2 ? -18 : 18) * signo]), [2.9, 0],
            ...Array.from({ length: 8 }, (_, i) => [4.58 + i * 0.2, (i % 2 ? -26 : 26) * signo]), // patadas del baile
            [p(4.6), -55], [p(4.9), -55], [p(4.95), 0], // piernas al frente al deslizarse
            [T_FIN, 0],
        ].map(([t, r]) => ({ offset: off(t), transform: `rotate(${r}deg)` })),
        tiempo,
    );
    pierna(piernaIzq, 1);
    pierna(piernaDer, -1);

    const brazo = (el, signo, final) => el.animate(
        [
            [0.9, 0], ...Array.from({ length: 8 }, (_, i) => [1.0 + i * 0.09, (i % 2 ? 16 : -16) * signo]), [1.7, 0],
            [2.1, 120 * signo], [2.4, 20 * signo], [2.9, 0],
            [3.12, 150 * signo], [3.5, 70 * signo], // brazos arriba en la voltereta
            [3.58, 75 * signo], [3.66, 60 * signo], [3.8, 20 * signo], // equilibrio
            [3.87, 130 * signo], [4.45, 20 * signo],
            ...Array.from({ length: 8 }, (_, i) => [4.58 + i * 0.2, ((i + (signo < 0 ? 1 : 0)) % 2 ? 35 : 150) * signo]), // brazos (y bastón) al ritmo
            [p(4.6), 40 * signo], [p(4.9), 40 * signo], [p(5.3), 0],
            ...final,
        ].map(([t, r]) => ({ offset: off(t), transform: `rotate(${r}deg)` })),
        tiempo,
    );
    brazo(brazoIzq, 1, [[T_FIN, 0]]);
    // El brazo derecho saluda al final.
    brazo(brazoDer, -1, [[p(5.72), 0], [p(5.8), -130], [p(5.86), -100], [p(5.92), -130], [T_FIN, -115]]);

    // ---- Mirada de Folio: arriba al detenerse, abajo al asomarse, al público al final.
    pupilas.animate(
        [
            [0.9, 1.4, 0], [1.72, 1.4, 0], [1.8, 0.5, -1.6], [2.0, 0.5, -1.6], [2.1, 1.4, 0],
            [2.95, 1.4, 0], [3.0, 1.2, 1.4], [3.08, 1.2, 1.4], [3.14, 1.4, 0],
            [4.5, 1.4, 0], [4.6, -0.6, 0.6], [p(4.4), -0.6, 0.6], [p(4.5), 1.4, 0], // mira al público mientras baila
            [p(5.32), 1.4, 0], [p(5.4), -0.6, 0.6], [T_FIN, -0.6, 0.6],
        ].map(([t, x, y]) => ({ offset: off(t), transform: `translate(${x}px, ${y}px)` })),
        tiempo,
    );

    // ---- Las O son ojos: su centro coral sigue a Folio y al final miran al público.
    const alcance = 0.075 * enPx;
    const mirar = (ojo) => {
        const cx = centro(ojo);
        const cy = ojo.offsetTop + ojo.offsetHeight / 2;
        const cuadros = ruta.filter(([t]) => t >= 1.7 && t <= p(5.22)).map(([t, x, y]) => {
            const dx = x - cx;
            const dy = y - H / 2 - cy;
            const d = Math.hypot(dx, dy) || 1;
            return [t, (dx / d) * alcance, (dy / d) * alcance];
        });
        return [[0.9, 0, 0], [1.5, 0, 0], ...cuadros, [p(5.4), 0, alcance * 0.25], [T_FIN, 0, alcance * 0.25]];
    };
    [ojo1, ojo2].forEach((ojo) => {
        ojo.animate(
            mirar(ojo).map(([t, x, y]) => ({ offset: off(t), transform: `translate(${x}px, ${y}px)` })),
            { ...tiempo, pseudoElement: '::after' },
        );
    });

    // Guiño de la segunda O al público.
    ojo2.animate(
        [
            { transform: 'scaleY(1)', transformOrigin: '50% 50%' },
            { transform: 'scale(1.06, .1)', transformOrigin: '50% 50%', offset: 0.35 },
            { transform: 'scale(1.06, .1)', transformOrigin: '50% 50%', offset: 0.6 },
            { transform: 'scaleY(1)', transformOrigin: '50% 50%' },
        ],
        { duration: 420, delay: ms(p(5.5)), easing: 'ease-in-out' },
    );

    // ---- Reacciones de la palabra.
    const hundir = (el, t, fuerza = 1) => el.animate(
        [
            { transform: 'translateY(0) scaleY(1)' },
            { transform: `translateY(${0.07 * fuerza}em) scaleY(${1 - 0.07 * fuerza})`, offset: 0.35 },
            { transform: 'translateY(-.02em) scaleY(1.02)', offset: 0.7 },
            { transform: 'translateY(0) scaleY(1)' },
        ],
        { duration: 320, delay: ms(t), easing: 'ease-out' },
    );
    hundir(letraB, 2.42);
    hundir(ojo1, 3.5, 1.3);
    hundir(letraK, 4.42);
    for (let i = 0; i < 8; i += 2) hundir(letraK, 4.58 + i * 0.2, 0.7); // la K rebota con cada paso de baile

    // La O se tambalea mientras Folio hace equilibrio encima.
    ojo1.animate(
        [{ transform: 'rotate(0)' }, { transform: 'rotate(-7deg)' }, { transform: 'rotate(6deg)' }, { transform: 'rotate(-3deg)' }, { transform: 'rotate(0)' }],
        { duration: 330, delay: ms(3.55), easing: 'ease-in-out' },
    );

    // El último punto se agacha cuando Folio lo salta.
    ultimo.animate(
        [{ transform: 'scale(1)' }, { transform: 'scale(1.2, .7)', offset: 0.4 }, { transform: 'scale(1)' }],
        { duration: 300, delay: ms(p(4.98)), easing: 'ease-out' },
    );
}
