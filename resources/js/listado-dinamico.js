// Mejora progresiva para Blade SSR; adaptar atributos, importar desde app.js.
export function iniciarListado(form) {
    const region = document.getElementById(form.dataset.region);
    const status = form.parentElement.querySelector('[data-list-status]');
    if (!region || !status) return;
    const chipsBox = form.querySelector('[data-chips]');
    let timer;
    let controller;
    let sequence = 0;

    function invalidar() {
        clearTimeout(timer);
        sequence += 1;
        controller?.abort();
    }

    function urlFormulario() {
        const url = new URL(form.action, window.location.href);
        url.search = '';
        for (const [key, value] of new FormData(form)) {
            if (typeof value === 'string' && value !== '' && key !== 'page') {
                url.searchParams.append(key, value);
            }
        }
        return url;
    }

    // Chips de filtros aplicados: cada uno quita su filtro y recarga.
    function etiquetaDe(control) {
        return control.labels?.[0]?.textContent.trim() || control.name;
    }
    function textoDe(control) {
        if (control.tagName === 'SELECT') return control.selectedOptions[0]?.textContent.trim() ?? '';
        if (control.type === 'date' && control.value) {
            const [a, m, d] = control.value.split('-');
            return `${d}/${m}/${a}`;
        }
        return control.value;
    }
    function pintarChips() {
        if (!chipsBox) return;
        chipsBox.replaceChildren();
        for (const control of form.elements) {
            if (!control.name || control.name === 'per_page' || control.name === 'orden' || control.type === 'submit' || control.type === 'button') continue;
            if (control.value === '') continue;
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'insignia gap-1 cursor-pointer';
            chip.setAttribute('aria-label', `Quitar filtro ${etiquetaDe(control)}: ${textoDe(control)}`);
            chip.textContent = `${etiquetaDe(control)}: ${textoDe(control)}  ×`;
            chip.addEventListener('click', () => {
                control.value = '';
                cargar(urlFormulario());
                control.focus();
            });
            chipsBox.append(chip);
        }
        chipsBox.hidden = chipsBox.childElementCount === 0;
    }

    // Una fecha «hasta» nunca puede ser anterior a «desde» (y viceversa).
    function limitarFechas() {
        const pares = [['fecha_desde', 'fecha_hasta'], ['desde', 'hasta']];
        for (const [d, h] of pares) {
            const a = form.elements[d], b = form.elements[h];
            if (!a || !b) continue;
            b.min = a.value || '';
            a.max = b.value || '';
        }
    }

    function resumen() {
        const total = region.querySelector('[data-total]');
        return total ? total.textContent.trim() : 'Sin resultados.';
    }

    async function cargar(url, cambiarUrl = true) {
        invalidar();
        if (url.origin !== window.location.origin) return;
        const actual = sequence;
        controller = new AbortController();
        region.setAttribute('aria-busy', 'true');
        limitarFechas();
        pintarChips();
        status.textContent = 'Cargando resultados…';
        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'text/html' },
                signal: controller.signal,
            });
            if (actual !== sequence) return;
            if (response.redirected || response.status === 401 || response.status === 419) {
                status.textContent = 'La sesión expiró. Recargue para iniciar sesión.';
                return;
            }
            if (!response.ok || !response.headers.get('content-type')?.includes('text/html')) {
                throw new Error('No se pudo actualizar la tabla. Revise los filtros.');
            }
            const html = await response.text();
            if (actual !== sequence) return;
            region.innerHTML = html; // Parcial Blade de confianza del mismo origen.
            if (cambiarUrl) window.history.replaceState(null, '', url);
            status.textContent = resumen();
        } catch (error) {
            if (actual === sequence && error.name !== 'AbortError') {
                status.textContent = error.message || 'Error al consultar los registros.';
            }
        } finally {
            if (actual === sequence) region.removeAttribute('aria-busy');
        }
    }

    limitarFechas();
    pintarChips();
    status.textContent = resumen();

    form.addEventListener('submit', event => {
        event.preventDefault();
        cargar(urlFormulario());
    });
    form.querySelector('[name="q"]')?.addEventListener('input', () => {
        invalidar();
        region.removeAttribute('aria-busy');
        status.textContent = 'Esperando búsqueda…';
        timer = setTimeout(() => cargar(urlFormulario()), 300);
    });
    form.addEventListener('change', event => {
        if (event.target.name !== 'q') cargar(urlFormulario());
    });
    form.addEventListener('reset', () => {
        invalidar();
        // Esperar al restablecimiento nativo de los controles.
        timer = setTimeout(() => cargar(urlFormulario()), 0);
    });
    region.addEventListener('click', event => {
        const link = event.target.closest('a[data-page-link], nav[role="navigation"] a');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const url = new URL(link.href, window.location.href);
        if (url.origin !== window.location.origin) return;
        event.preventDefault();
        cargar(url);
    });
    window.addEventListener('popstate', () => {
        const url = new URL(window.location.href);
        for (const control of form.elements) {
            if (!control.name || ['submit', 'reset', 'button'].includes(control.type)) continue;
            // Patrón para búsqueda y filtros de texto/select/date simples.
            control.value = url.searchParams.get(control.name) ?? '';
        }
        cargar(url, false);
    });
}
