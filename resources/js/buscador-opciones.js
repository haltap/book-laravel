// Listas con muchas opciones: desplegable con barra de búsqueda (select simple), o una barra
// aparte (selección múltiple y pastillas). Mejora progresiva: sin JavaScript el campo sigue completo.
const normalizar = texto => texto.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
const limpiar = texto => texto.replace(/\s+/g, ' ').trim();
const LUPA = '<svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-stone-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="9" r="6"/><path d="m14 14 4 4" stroke-linecap="round"/></svg>';
let serie = 0;

/** Más de 3 opciones reales (sin contar «Todos» o «Seleccione…»), o pedido expresamente. */
function necesitaBuscador(select) {
    if (select.hasAttribute('data-sin-buscador') || select.hasAttribute('data-selector')) return false;
    return select.hasAttribute('data-buscable') || [...select.options].filter(o => o.value !== '').length > 3;
}

function crearBuscador(control, etiqueta) {
    const caja = document.createElement('div');
    caja.className = 'relative mb-2';
    caja.innerHTML = LUPA;
    const entrada = document.createElement('input');
    entrada.type = 'search';
    entrada.id = `buscar-${control.id || ++serie}`;
    entrada.className = 'campo pl-9';
    entrada.placeholder = etiqueta;
    entrada.autocomplete = 'off';
    entrada.setAttribute('aria-label', etiqueta);
    // Sin name: el buscador nunca se envía con el formulario.
    entrada.addEventListener('keydown', event => { if (event.key === 'Enter') event.preventDefault(); });
    const estado = document.createElement('p');
    estado.className = 'mt-1 min-h-4 text-xs text-stone-600';
    estado.setAttribute('role', 'status');
    estado.setAttribute('aria-live', 'polite');
    caja.append(entrada);
    return { caja, entrada, estado };
}

// <select> simple: queda oculto (sigue siendo el que se envía) y se maneja desde un desplegable propio.
function iniciarDesplegable(select) {
    if (select.dataset.buscadorListo) return;
    select.dataset.buscadorListo = '1';
    const id = `combo-${++serie}`;
    const etiqueta = select.labels?.[0];
    const nombre = limpiar(etiqueta?.textContent ?? select.getAttribute('aria-label') ?? '');

    const caja = document.createElement('div');
    caja.className = 'combo';
    const boton = document.createElement('button');
    boton.type = 'button';
    boton.className = `${select.className} combo-boton`;
    boton.setAttribute('aria-haspopup', 'listbox');
    boton.setAttribute('aria-expanded', 'false');
    boton.innerHTML = '<span class="combo-texto"></span><svg class="combo-flecha" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 8 5 5 5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
    const panel = document.createElement('div');
    panel.className = 'combo-panel';
    panel.hidden = true;
    const zona = document.createElement('div');
    zona.className = 'relative';
    zona.innerHTML = LUPA;
    const entrada = document.createElement('input');
    entrada.type = 'search';
    entrada.className = 'campo pl-9';
    entrada.autocomplete = 'off';
    entrada.placeholder = select.dataset.buscable || 'Escriba para buscar…';
    entrada.setAttribute('role', 'combobox');
    entrada.setAttribute('aria-label', `Buscar en ${nombre || 'la lista'}`);
    entrada.setAttribute('aria-autocomplete', 'list');
    entrada.setAttribute('aria-controls', `${id}-lista`);
    entrada.setAttribute('aria-expanded', 'true');
    zona.append(entrada);
    const lista = document.createElement('ul');
    lista.id = `${id}-lista`;
    lista.className = 'combo-lista';
    lista.setAttribute('role', 'listbox');
    lista.setAttribute('aria-label', nombre || 'Opciones');
    const vacio = document.createElement('p');
    vacio.className = 'combo-vacio';
    vacio.setAttribute('role', 'status');
    panel.append(zona, lista, vacio);
    caja.append(boton, panel);

    // El select queda fuera de la vista y del orden de tabulación.
    select.className = 'combo-original';
    select.tabIndex = -1;
    select.setAttribute('aria-hidden', 'true');
    select.after(caja);

    let activa = -1;

    const sincronizar = () => {
        const elegida = select.options[select.selectedIndex];
        const texto = elegida ? limpiar(elegida.textContent) : '';
        boton.querySelector('.combo-texto').textContent = texto;
        boton.title = texto;
        boton.disabled = select.disabled;
        boton.setAttribute('aria-label', nombre ? `${nombre}: ${texto}` : texto);
        boton.toggleAttribute('data-activo', Boolean(select.value) && select.options[0]?.value === '');
        if (select.getAttribute('aria-invalid')) boton.setAttribute('aria-invalid', select.getAttribute('aria-invalid'));
        else boton.removeAttribute('aria-invalid');
    };

    const marcar = indice => {
        const items = [...lista.children];
        items.forEach(item => item.removeAttribute('data-actual'));
        activa = items.length ? (indice + items.length) % items.length : -1;
        if (activa < 0) {
            entrada.removeAttribute('aria-activedescendant');
            return;
        }
        items[activa].setAttribute('data-actual', '');
        items[activa].scrollIntoView({ block: 'nearest' });
        entrada.setAttribute('aria-activedescendant', items[activa].id);
    };

    const pintar = () => {
        const q = normalizar(entrada.value);
        const opciones = [...select.options].filter(o => q === '' || (o.value !== '' && normalizar(o.textContent).includes(q)));
        lista.replaceChildren(...opciones.map(o => {
            const item = document.createElement('li');
            item.id = `${id}-${o.index}`;
            item.className = 'combo-opcion';
            item.dataset.indice = o.index;
            item.setAttribute('role', 'option');
            item.setAttribute('aria-selected', String(o.index === select.selectedIndex));
            // «Título — ISBN — existencias» se lee en dos renglones.
            const [principal, ...resto] = limpiar(o.textContent).split(' — ');
            const primero = document.createElement('span');
            primero.textContent = principal;
            item.append(primero);
            if (resto.length) {
                const segundo = document.createElement('small');
                segundo.textContent = resto.join(' · ');
                item.append(segundo);
            }
            return item;
        }));
        vacio.textContent = opciones.length ? '' : 'Sin coincidencias.';
        const elegida = opciones.findIndex(o => o.index === select.selectedIndex);
        marcar(q === '' && elegida >= 0 ? elegida : 0);
    };

    const cerrar = (enfocar = false) => {
        if (panel.hidden) return;
        panel.hidden = true;
        boton.setAttribute('aria-expanded', 'false');
        if (enfocar) boton.focus();
    };
    const abrir = () => {
        panel.hidden = false;
        boton.setAttribute('aria-expanded', 'true');
        entrada.value = '';
        // Cerca del borde derecho el panel se alinea a la derecha.
        panel.classList.toggle('combo-panel-derecha', caja.getBoundingClientRect().left + 288 > document.documentElement.clientWidth);
        pintar();
        entrada.focus();
    };
    const elegir = indice => {
        const cambia = select.selectedIndex !== indice;
        select.selectedIndex = indice;
        cerrar(true);
        if (!cambia) return;
        select.dispatchEvent(new Event('input', { bubbles: true }));
        select.dispatchEvent(new Event('change', { bubbles: true }));
    };

    boton.addEventListener('click', () => (panel.hidden ? abrir() : cerrar()));
    boton.addEventListener('keydown', event => {
        if (event.key === 'ArrowDown') { event.preventDefault(); abrir(); }
    });
    etiqueta?.addEventListener('click', event => { event.preventDefault(); boton.focus(); });
    // Lo que se escribe aquí no es un filtro: no debe llegar al formulario.
    entrada.addEventListener('input', event => { event.stopPropagation(); pintar(); });
    entrada.addEventListener('change', event => event.stopPropagation());
    entrada.addEventListener('keydown', event => {
        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            marcar(activa + (event.key === 'ArrowDown' ? 1 : -1));
        } else if (event.key === 'Enter') {
            event.preventDefault();
            const item = lista.children[activa];
            if (item) elegir(Number(item.dataset.indice));
        } else if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            cerrar(true);
        }
    });
    lista.addEventListener('mousedown', event => event.preventDefault());
    lista.addEventListener('click', event => {
        const item = event.target.closest('[role="option"]');
        if (item) elegir(Number(item.dataset.indice));
    });
    caja.addEventListener('focusout', event => { if (!caja.contains(event.relatedTarget)) cerrar(); });
    document.addEventListener('click', event => { if (!caja.contains(event.target) && event.target !== etiqueta) cerrar(); });

    // Cambios hechos por otros guiones («Limpiar», quitar un filtro, deshabilitar).
    ['value', 'selectedIndex'].forEach(propiedad => {
        const original = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, propiedad);
        Object.defineProperty(select, propiedad, {
            configurable: true,
            get() { return original.get.call(this); },
            set(valor) { original.set.call(this, valor); sincronizar(); },
        });
    });
    select.addEventListener('change', sincronizar);
    select.addEventListener('invalid', () => boton.setAttribute('aria-invalid', 'true'));
    select.form?.addEventListener('reset', () => setTimeout(sincronizar));
    new MutationObserver(sincronizar).observe(select, { attributes: true, attributeFilter: ['disabled', 'aria-invalid'], childList: true });
    sincronizar();
}

// <select multiple>: se reconstruyen las opciones y se conservan siempre las elegidas.
function iniciarMultiple(select) {
    if (select.dataset.buscadorListo) return;
    select.dataset.buscadorListo = '1';
    const todas = [...select.options].map(o => ({ value: o.value, text: o.textContent, selected: o.selected }));
    const { caja, entrada, estado } = crearBuscador(select, select.dataset.buscable || 'Escriba para buscar…');
    const tamano = select.size;
    select.before(caja);
    select.after(estado);

    select.addEventListener('change', () => {
        const marcadas = new Set([...select.selectedOptions].map(o => o.value));
        todas.forEach(o => { o.selected = marcadas.has(o.value); });
    });

    entrada.addEventListener('input', () => {
        const q = normalizar(entrada.value);
        const visibles = todas.filter(o => o.selected || q === '' || normalizar(o.text).includes(q));
        const coincidencias = todas.filter(o => q !== '' && normalizar(o.text).includes(q)).length;
        select.replaceChildren(...visibles.map(o => new Option(o.text, o.value, false, o.selected)));
        if (tamano) select.size = tamano;
        estado.textContent = q === '' ? '' : (coincidencias === 0 ? 'Sin coincidencias.' : `${coincidencias} ${coincidencias === 1 ? 'coincidencia' : 'coincidencias'}.`);
    });
}

// Pastillas (casillas): se ocultan las que no coinciden, las marcadas siguen visibles.
function iniciarPastillas(grupo) {
    if (grupo.dataset.buscadorListo) return;
    grupo.dataset.buscadorListo = '1';
    const items = [...grupo.querySelectorAll('.chip-opcion')];
    const { caja, entrada, estado } = crearBuscador(grupo, grupo.dataset.buscablePastillas);
    grupo.before(caja);
    grupo.after(estado);
    entrada.addEventListener('input', () => {
        const q = normalizar(entrada.value);
        let n = 0;
        items.forEach(item => {
            const coincide = q === '' || normalizar(item.textContent).includes(q);
            const marcada = item.querySelector('input').checked;
            item.hidden = !(coincide || marcada);
            if (coincide && q !== '') n += 1;
        });
        estado.textContent = q === '' ? '' : (n === 0 ? 'Sin coincidencias.' : `${n} ${n === 1 ? 'coincidencia' : 'coincidencias'}.`);
    });
}

export function iniciarBuscadores(raiz = document) {
    raiz.querySelectorAll('select:not([multiple])').forEach(select => { if (necesitaBuscador(select)) iniciarDesplegable(select); });
    raiz.querySelectorAll('select[multiple]').forEach(select => { if (necesitaBuscador(select)) iniciarMultiple(select); });
    raiz.querySelectorAll('[data-buscable-pastillas]').forEach(iniciarPastillas);
}
