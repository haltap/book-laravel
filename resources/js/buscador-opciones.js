// Barra de búsqueda aparte para campos con muchas opciones (select, lista múltiple o pastillas).
// Mejora progresiva: sin JavaScript el campo sigue funcionando completo.
const normalizar = texto => texto.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();

function crearBuscador(control, etiqueta) {
    const caja = document.createElement('div');
    caja.className = 'relative mb-2';
    const id = `buscar-${control.id || Math.random().toString(36).slice(2)}`;
    caja.innerHTML = `<svg class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-stone-500" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="9" cy="9" r="6"/><path d="m14 14 4 4" stroke-linecap="round"/></svg>`;
    const entrada = document.createElement('input');
    entrada.type = 'search';
    entrada.id = id;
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

// <select> simple o múltiple: se reconstruyen las opciones y se conservan siempre las elegidas.
function iniciarSelect(select) {
    if (select.dataset.buscadorListo) return;
    select.dataset.buscadorListo = '1';
    const todas = [...select.options].map(o => ({ value: o.value, text: o.textContent, selected: o.selected, vacia: o.value === '', datos: { ...o.dataset } }));
    const { caja, entrada, estado } = crearBuscador(select, select.dataset.buscable);
    const tamano = select.multiple ? select.size : 0;
    select.before(caja);
    select.after(estado);

    select.addEventListener('change', () => {
        const marcadas = new Set([...select.selectedOptions].map(o => o.value));
        todas.forEach(o => { o.selected = marcadas.has(o.value); });
        if (!select.multiple) select.removeAttribute('size');
    });

    entrada.addEventListener('input', () => {
        const q = normalizar(entrada.value);
        const visibles = todas.filter(o => o.vacia || o.selected || q === '' || normalizar(o.text).includes(q));
        const coincidencias = todas.filter(o => !o.vacia && q !== '' && normalizar(o.text).includes(q)).length;
        select.replaceChildren(...visibles.map(o => {
            const opcion = new Option(o.text, o.value, false, o.selected);
            Object.assign(opcion.dataset, o.datos);
            return opcion;
        }));
        if (!select.multiple) {
            if (q !== '') select.size = Math.min(visibles.length, 6);
            else select.removeAttribute('size');
        } else if (tamano) {
            select.size = tamano;
        }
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
    raiz.querySelectorAll('select[data-buscable]').forEach(iniciarSelect);
    raiz.querySelectorAll('[data-buscable-pastillas]').forEach(iniciarPastillas);
}
