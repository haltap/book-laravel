// Ficha del título digital (lista de capítulos o páginas) y lector. PDF.js dibuja
// el PDF protegido: llega por la misma ruta con sesión que ya verifica la licencia.
import * as pdfjs from 'pdfjs-dist/legacy/build/pdf.mjs';
import worker from 'pdfjs-dist/legacy/build/pdf.worker.min.mjs?url';

pdfjs.GlobalWorkerOptions.workerSrc = worker;

// Sin descarga completa por adelantado: solo los rangos que se van mostrando.
const abrir = (url) => pdfjs.getDocument({ url, disableAutoFetch: true, disableStream: true }).promise;

/** Capítulos de los marcadores del PDF; sin ellos, sus páginas (en bloques si es largo). */
async function partes(doc) {
    const marcadores = [];
    for (const item of (await doc.getOutline()) ?? []) {
        const destino = typeof item.dest === 'string' ? await doc.getDestination(item.dest) : item.dest;
        if (destino) marcadores.push({ titulo: item.title, inicio: (await doc.getPageIndex(destino[0])) + 1 });
    }
    marcadores.sort((a, b) => a.inicio - b.inicio);
    if (marcadores.length) {
        if (marcadores[0].inicio > 1) marcadores.unshift({ titulo: 'Preliminares', inicio: 1 });
        return marcadores.map((p, i) => ({ ...p, fin: (marcadores[i + 1]?.inicio ?? doc.numPages + 1) - 1 }));
    }
    const bloque = doc.numPages > 30 ? 10 : 1;
    return Array.from({ length: Math.ceil(doc.numPages / bloque) }, (_, i) => {
        const inicio = i * bloque + 1;
        const fin = Math.min(doc.numPages, inicio + bloque - 1);
        return { titulo: inicio === fin ? `Página ${inicio}` : `Páginas ${inicio} a ${fin}`, inicio, fin };
    });
}

/** Inicia el dibujo y devuelve la tarea (envuelta, para poder cancelarla). */
function dibujar(pagina, canvas, ancho) {
    const escala = ancho / pagina.getViewport({ scale: 1 }).width;
    const nitidez = window.devicePixelRatio || 1;
    const vista = pagina.getViewport({ scale: escala * nitidez });
    canvas.width = vista.width;
    canvas.height = vista.height;
    canvas.style.width = `${vista.width / nitidez}px`;
    return pagina.render({ canvas, canvasContext: canvas.getContext('2d'), viewport: vista });
}

async function ficha(raiz) {
    const lista = raiz.querySelector('[data-partes]');
    const plantilla = raiz.querySelector('template');
    const doc = await abrir(raiz.dataset.archivo);
    const actual = Number(raiz.dataset.pagina) || 0;
    const leidas = Math.round((Number(raiz.dataset.porcentaje) / 100) * doc.numPages);

    const miniaturas = new IntersectionObserver((entradas) => entradas.forEach(async ({ isIntersecting, target }) => {
        if (!isIntersecting) return;
        miniaturas.unobserve(target);
        dibujar(await doc.getPage(Number(target.dataset.paginaMiniatura)), target, 64);
    }), { rootMargin: '200px' });

    const secciones = await partes(doc);
    secciones.forEach((parte, i) => {
        const fila = plantilla.content.firstElementChild.cloneNode(true);
        fila.querySelector('[data-numero]').textContent = `#${String(i + 1).padStart(3, '0')}`;
        fila.querySelector('[data-titulo]').textContent = parte.titulo;
        const marca = fila.querySelector('[data-marca]');
        const aqui = actual >= parte.inicio && actual <= parte.fin;
        const leida = !aqui && parte.fin <= leidas;
        marca.textContent = aqui ? 'Va por aquí' : leida ? 'Leída' : 'Disponible';
        marca.classList.add(...(aqui ? ['bg-bosque-300', 'text-tinta'] : leida ? ['bg-bosque-100', 'text-bosque-700'] : ['border', 'border-bosque-200', 'text-stone-700']));
        fila.querySelector('a').href = `${raiz.dataset.leer}?pagina=${parte.inicio}`;
        const canvas = fila.querySelector('canvas');
        canvas.dataset.paginaMiniatura = parte.inicio;
        lista.append(fila);
        miniaturas.observe(canvas);
    });
    raiz.querySelector('[data-partes-estado]').textContent =
        `${secciones.length} ${secciones.length === 1 ? 'parte' : 'partes'} · ${doc.numPages} ${doc.numPages === 1 ? 'página' : 'páginas'}`;

    raiz.querySelectorAll('[data-orden]').forEach((boton) => boton.addEventListener('click', () => {
        if (boton.getAttribute('aria-pressed') === 'true') return;
        raiz.querySelectorAll('[data-orden]').forEach((b) => b.setAttribute('aria-pressed', String(b === boton)));
        lista.append(...[...lista.children].reverse());
    }));
}

async function lector(raiz) {
    const $ = (nombre) => raiz.querySelector(`[data-${nombre}]`);
    const canvas = $('hoja');
    const selector = $('selector');
    const doc = await abrir(raiz.dataset.archivo);
    const secciones = await partes(doc);
    const pedida = Number(new URLSearchParams(window.location.search).get('pagina')) || Number(raiz.dataset.pagina) || 1;
    let numero = Math.min(doc.numPages, Math.max(1, pedida));
    let maximo = Number(raiz.dataset.porcentaje) || 0;
    let zoom = Number(localStorage.getItem('lector-zoom')) || 1;
    let tarea;
    let turno = 0;
    let espera;
    let pendiente = false;
    let completa = localStorage.getItem('lector-ajuste') === 'pagina';
    let vertical = localStorage.getItem('lector-modo') === 'vertical';
    const area = $('area');
    const columna = $('columna');
    const hojas = []; // lectura vertical: un hueco por página, que se dibuja al acercarse
    let observador;
    const deslizador = $('deslizador');
    deslizador.max = doc.numPages;

    secciones.forEach((parte) => selector.add(new Option(parte.titulo, parte.inicio)));

    function guardar() {
        if (!pendiente) return;
        pendiente = false;
        fetch(raiz.dataset.avance, {
            method: 'POST',
            keepalive: true,
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ _method: 'PUT', paginaActual: numero, porcentajeAvance: maximo.toFixed(2) }),
        }).then((r) => { $('guardado').textContent = r.ok ? 'Avance guardado' : 'No se pudo guardar el avance'; })
            .catch(() => { $('guardado').textContent = 'Sin conexión: el avance no se guardó'; });
    }

    /** Ancho en pantalla de una página según el espacio, el ajuste y el zoom. */
    function anchoPara(pagina) {
        let ancho = Math.min(760, area.clientWidth - 24);
        if (completa) {
            // La página entera cabe en el alto disponible: no hace falta desplazarse.
            const hoja = pagina.getViewport({ scale: 1 });
            ancho = Math.min(ancho, (area.clientHeight - 24) * (hoja.width / hoja.height));
        }
        return Math.max(160, ancho) * zoom;
    }

    async function mostrar() {
        const actual = ++turno;
        tarea?.cancel();
        const pagina = await doc.getPage(numero);
        if (actual !== turno) return;
        tarea = dibujar(pagina, canvas, anchoPara(pagina));
        tarea.promise.catch(() => {}); // se cancela al pasar de página deprisa
    }

    function soltar(hoja) {
        hoja.tarea?.cancel();
        hoja.dibujada = false;
        const lienzo = hoja.caja.firstElementChild;
        if (lienzo) lienzo.width = lienzo.height = 0; // libera la memoria de las páginas lejanas
        hoja.caja.replaceChildren();
    }

    async function pintar(hoja, n) {
        if (hoja.dibujada) return;
        hoja.dibujada = true;
        const pagina = await doc.getPage(n);
        if (!hoja.dibujada) return;
        const lienzo = document.createElement('canvas');
        lienzo.setAttribute('role', 'img');
        lienzo.setAttribute('aria-label', `Página ${n} de ${doc.numPages}`);
        const tareaHoja = dibujar(pagina, lienzo, anchoPara(pagina));
        hoja.tarea = tareaHoja;
        hoja.caja.style.width = lienzo.style.width;
        const vista = pagina.getViewport({ scale: 1 });
        hoja.caja.style.aspectRatio = `${vista.width} / ${vista.height}`;
        hoja.caja.replaceChildren(lienzo);
        tareaHoja.promise.catch(() => {});
    }

    async function armarColumna() {
        observador?.disconnect();
        hojas.forEach(soltar);
        const primera = await doc.getPage(1);
        const vista = primera.getViewport({ scale: 1 });
        const ancho = anchoPara(primera);
        if (!hojas.length) {
            for (let n = 1; n <= doc.numPages; n++) {
                const caja = document.createElement('div');
                caja.className = 'lector-hoja';
                caja.dataset.n = n;
                columna.append(caja);
                hojas.push({ caja, dibujada: false });
            }
        }
        hojas.forEach(({ caja }) => {
            caja.style.width = `${ancho}px`;
            caja.style.aspectRatio = `${vista.width} / ${vista.height}`;
        });
        observador = new IntersectionObserver((entradas) => entradas.forEach(({ isIntersecting, target }) => {
            const n = Number(target.dataset.n);
            if (isIntersecting) pintar(hojas[n - 1], n);
            else soltar(hojas[n - 1]);
        }), { root: area, rootMargin: '900px 0px' });
        hojas.forEach(({ caja }) => observador.observe(caja));
        desplazar();
    }

    const desplazar = () => { area.scrollTop = hojas[numero - 1] ? hojas[numero - 1].caja.offsetTop - columna.offsetTop : 0; };

    /** Controles, avance y guardado de la página actual (sin moverla). */
    function actualizar() {
        const parte = [...secciones].reverse().find((p) => p.inicio <= numero);
        selector.value = parte.inicio;
        $('parte').textContent = parte.titulo;
        deslizador.value = numero;
        deslizador.setAttribute('aria-valuetext', `Página ${numero} de ${doc.numPages}`);
        $('porciento').textContent = `${Math.round((numero / doc.numPages) * 100)} %`;
        $('contador').textContent = `Página ${numero} de ${doc.numPages}`;
        canvas.setAttribute('aria-label', `Página ${numero} de ${doc.numPages}`);
        maximo = Math.max(maximo, (numero / doc.numPages) * 100);
        $('barra').style.width = `${(numero / doc.numPages) * 100}%`;
        $('anterior').disabled = numero === 1;
        $('siguiente').disabled = numero === doc.numPages;
        history.replaceState(null, '', `?pagina=${numero}`);
        pendiente = true;
        clearTimeout(espera);
        espera = setTimeout(guardar, 800);
    }

    function ir(destino) {
        numero = Math.min(doc.numPages, Math.max(1, destino));
        actualizar();
        if (vertical) {
            desplazar();
        } else {
            area.scrollTo(0, 0);
            mostrar();
        }
    }

    const redibujar = () => (vertical ? armarColumna() : mostrar());

    function modo(valor) {
        vertical = valor;
        localStorage.setItem('lector-modo', valor ? 'vertical' : 'pagina');
        $('vertical').setAttribute('aria-pressed', String(valor));
        canvas.hidden = valor;
        columna.hidden = !valor;
        if (!valor) {
            observador?.disconnect();
            hojas.forEach(soltar);
        }
        redibujar();
    }

    // En lectura vertical, la página actual es la que cruza la mitad de la pantalla.
    let cuadro;
    area.addEventListener('scroll', () => {
        if (!vertical || cuadro) return;
        cuadro = requestAnimationFrame(() => {
            cuadro = null;
            const medio = area.getBoundingClientRect().top + area.clientHeight / 2;
            const alFinal = area.scrollTop + area.clientHeight >= area.scrollHeight - 2;
            let vista = alFinal ? doc.numPages : 1;
            if (!alFinal) {
                for (const { caja } of hojas) {
                    if (caja.getBoundingClientRect().top > medio) break;
                    vista = Number(caja.dataset.n);
                }
            }
            if (vista !== numero) {
                numero = vista;
                actualizar();
            }
        });
    }, { passive: true });

    function barras(ocultas) {
        raiz.classList.toggle('sin-barras', ocultas);
        // El foco pasa al botón que deshace el cambio, para no perderse con el teclado.
        $(ocultas ? 'mostrar-barras' : 'ocultar').focus({ preventScroll: true });
        redibujar(); // cambia el alto disponible
    }

    function pantalla() {
        if (document.fullscreenElement) document.exitFullscreen();
        else document.documentElement.requestFullscreen().catch(() => { $('guardado').textContent = 'El navegador no permitió la pantalla completa'; });
    }

    function acercar(paso) {
        zoom = Math.min(2.4, Math.max(0.6, Math.round((zoom + paso) * 10) / 10));
        localStorage.setItem('lector-zoom', zoom);
        $('zoom').textContent = `${Math.round(zoom * 100)} %`;
        redibujar();
    }

    function ajuste(valor) {
        completa = valor;
        localStorage.setItem('lector-ajuste', valor ? 'pagina' : 'ancho');
        $('ajuste').setAttribute('aria-pressed', String(valor));
    }

    function tema(nombre) {
        raiz.dataset.tema = nombre;
        // El lector no usa la cabecera de la tienda: la clase .dark le da la paleta a sus botones.
        document.documentElement.classList.toggle('dark', nombre === 'oscuro');
        $('cambiar-tema').setAttribute('aria-pressed', String(nombre === 'oscuro'));
    }

    $('anterior').addEventListener('click', () => ir(numero - 1));
    $('siguiente').addEventListener('click', () => ir(numero + 1));
    selector.addEventListener('change', () => ir(Number(selector.value)));
    $('menos').addEventListener('click', () => acercar(-0.2));
    $('mas').addEventListener('click', () => acercar(0.2));
    $('cambiar-tema').addEventListener('click', () => {
        const nombre = raiz.dataset.tema === 'oscuro' ? 'claro' : 'oscuro';
        localStorage.setItem('lector-tema', nombre);
        tema(nombre);
    });
    $('ajuste').addEventListener('click', () => {
        ajuste(!completa);
        // «Página completa» parte del 100 %: con otro zoom la página no cabría.
        if (completa) zoom = 1;
        acercar(0);
    });
    $('vertical').addEventListener('click', () => modo(!vertical));
    $('ocultar').addEventListener('click', () => barras(true));
    $('mostrar-barras').addEventListener('click', () => barras(false));
    if (document.fullscreenEnabled) {
        $('pantalla').hidden = false;
        $('pantalla').addEventListener('click', pantalla);
        document.addEventListener('fullscreenchange', () => {
            const activa = Boolean(document.fullscreenElement);
            $('pantalla').setAttribute('aria-pressed', String(activa));
            $('icono-ampliar').hidden = activa;
            $('icono-reducir').hidden = !activa;
        });
    }
    deslizador.addEventListener('change', () => ir(Number(deslizador.value)));
    deslizador.addEventListener('input', () => { $('contador').textContent = `Página ${deslizador.value} de ${doc.numPages}`; });

    // Deslizar con el dedo pasa de página (solo si la hoja no necesita desplazamiento horizontal).
    let toque;
    $('area').addEventListener('touchstart', (e) => { toque = e.touches.length === 1 ? e.touches[0] : null; }, { passive: true });
    $('area').addEventListener('touchend', (e) => {
        if (vertical || !toque || $('area').scrollWidth > $('area').clientWidth) return;
        const dx = e.changedTouches[0].clientX - toque.clientX;
        const dy = e.changedTouches[0].clientY - toque.clientY;
        if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy) * 2) ir(numero + (dx < 0 ? 1 : -1));
    }, { passive: true });
    document.addEventListener('keydown', (event) => {
        if (event.target.matches('select, input') || event.ctrlKey || event.metaKey) return;
        // En vertical, AvPág y RePág desplazan como en cualquier documento.
        if (event.key === 'ArrowRight' || (!vertical && event.key === 'PageDown')) ir(numero + 1);
        if (event.key === 'ArrowLeft' || (!vertical && event.key === 'PageUp')) ir(numero - 1);
        if (event.key.toLowerCase() === 'v') modo(!vertical);
        if (event.key.toLowerCase() === 'f' && document.fullscreenEnabled) pantalla();
        if (event.key === 'Home') ir(1);
        if (event.key === 'End') ir(doc.numPages);
        if (event.key === '+' || event.key === '=') acercar(0.2);
        if (event.key === '-') acercar(-0.2);
        // Escape vuelve a la ficha del título (el avance ya se guarda al salir).
        const ocultas = raiz.classList.contains('sin-barras');
        if (event.key.toLowerCase() === 'h') barras(!ocultas);
        // Con las barras ocultas, Esc las devuelve en lugar de salir del libro.
        if (event.key === 'Escape' && !document.fullscreenElement) {
            if (ocultas) barras(false);
            else $('volver').click();
        }
    });
    let redimension;
    window.addEventListener('resize', () => { clearTimeout(redimension); redimension = setTimeout(redibujar, 200); });
    window.addEventListener('pagehide', guardar);

    // Sin elección propia en el lector, sigue el tema del sitio.
    const sitio = localStorage.getItem('book-tema') ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    tema(localStorage.getItem('lector-tema') || (sitio === 'dark' ? 'oscuro' : 'claro'));
    ajuste(completa);
    $('zoom').textContent = `${Math.round(zoom * 100)} %`;
    $('cargando').remove();
    actualizar();
    modo(vertical);
    area.focus({ preventScroll: true });
}

for (const [selector, iniciar] of [['[data-ficha]', ficha], ['[data-lector]', lector]]) {
    const raiz = document.querySelector(selector);
    if (raiz) {
        iniciar(raiz).catch((error) => {
            console.error(error);
            raiz.querySelector('[data-error]').hidden = false;
            raiz.querySelector('[data-cargando]')?.remove();
        });
    }
}
