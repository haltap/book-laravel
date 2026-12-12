/**
 * Rango con dos tiradores. Los campos numéricos (con nombre) son la fuente de verdad;
 * la barra solo los refleja. En los extremos el campo queda vacío: «sin límite».
 */
export function iniciarRangos(raiz = document) {
    raiz.querySelectorAll('[data-rango]').forEach(caja => {
        if (caja.dataset.rangoListo) return;
        caja.dataset.rangoListo = '1';

        const min = Number(caja.dataset.min);
        const max = Number(caja.dataset.max);
        const a = caja.querySelector('[data-rango-a]');
        const b = caja.querySelector('[data-rango-b]');
        const campoMin = caja.querySelector('[data-rango-min]');
        const campoMax = caja.querySelector('[data-rango-max]');
        const activo = caja.querySelector('[data-rango-activo]');
        const resumen = caja.querySelector('[data-rango-resumen]');
        const prefijo = campoMin.closest('.relative')?.querySelector('span')?.textContent.trim() ?? '';
        const limitar = v => Math.min(max, Math.max(min, v));

        function pintar() {
            const x = Number(a.value), y = Number(b.value);
            const span = max - min || 1;
            activo.style.left = `${((x - min) / span) * 100}%`;
            activo.style.right = `${100 - ((y - min) / span) * 100}%`;
            const todo = x <= min && y >= max;
            resumen.textContent = todo ? 'Cualquiera' : `${prefijo} ${x} – ${prefijo} ${y}`.replaceAll('  ', ' ').trim();
            // El tirador más cercano al otro queda encima para poder separarlos en el extremo.
            a.style.zIndex = x >= max - (max - min) / 20 ? 3 : 2;
        }

        // Campos numéricos → barra.
        function desdeCampos() {
            const vMin = campoMin.value === '' ? min : limitar(Number(campoMin.value));
            const vMax = campoMax.value === '' ? max : limitar(Number(campoMax.value));
            a.value = Math.min(vMin, vMax);
            b.value = Math.max(vMin, vMax);
            pintar();
        }

        // Barra → campos (vacío en el extremo).
        function haciaCampos() {
            campoMin.value = Number(a.value) <= min ? '' : a.value;
            campoMax.value = Number(b.value) >= max ? '' : b.value;
            pintar();
        }

        a.addEventListener('input', () => { if (Number(a.value) > Number(b.value)) a.value = b.value; haciaCampos(); });
        b.addEventListener('input', () => { if (Number(b.value) < Number(a.value)) b.value = a.value; haciaCampos(); });
        // Al soltar el tirador se lanza la búsqueda (el formulario escucha «change» de los campos).
        const soltar = campo => () => campo.dispatchEvent(new Event('change', { bubbles: true }));
        a.addEventListener('change', soltar(campoMin));
        b.addEventListener('change', soltar(campoMax));

        campoMin.addEventListener('input', desdeCampos);
        campoMax.addEventListener('input', desdeCampos);
        // Si el usuario cruza los valores al escribir, se corrigen al confirmar.
        [campoMin, campoMax].forEach(c => c.addEventListener('change', () => {
            if (campoMin.value !== '' && campoMax.value !== '' && Number(campoMin.value) > Number(campoMax.value)) {
                [campoMin.value, campoMax.value] = [campoMax.value, campoMin.value];
            }
            desdeCampos();
        }));

        const form = caja.closest('form');
        form?.addEventListener('reset', () => { desdeCampos(); setTimeout(desdeCampos, 0); });
        desdeCampos();
    });
}
