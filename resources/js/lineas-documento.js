// Agrega y quita filas de detalle en formularios de documentos (orden de venta).
// Sin JS el formulario sigue funcionando con las filas vacías que dibuja el servidor.
import { iniciarBuscadores } from './buscador-opciones';

const ISV = 15;
const dinero = n => 'L ' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export function iniciarLineas(contenedor) {
    const cuerpo = contenedor.querySelector('[data-lineas-cuerpo]');
    const plantilla = contenedor.querySelector('template[data-lineas-plantilla]');
    const resumen = contenedor.closest('form')?.querySelector('[data-orden-resumen]');
    let siguiente = cuerpo.querySelectorAll('[data-linea]').length;

    const calcular = () => {
        let subtotal = 0;
        cuerpo.querySelectorAll('[data-linea]').forEach(fila => {
            const libro = fila.querySelector('select[name$="[libroId]"]');
            const modalidad = fila.querySelector('select[name$="[modalidadLibroId]"]');
            const cantidad = fila.querySelector('input[name$="[cantidad]"]');
            const precio = fila.querySelector('input[name$="[precioUnitario]"]');
            const digital = modalidad?.selectedOptions[0]?.dataset.codigo === 'DIGITAL';
            if (digital && cantidad) { cantidad.value = 1; cantidad.max = 1; } else if (cantidad) { cantidad.max = 999; }
            const base = Number(libro?.selectedOptions[0]?.dataset.precio ?? 0);
            const unitario = precio && precio.value !== '' ? Number(precio.value) : base;
            const n = Number(cantidad?.value ?? 0);
            const lineaTotal = Number.isFinite(unitario * n) ? unitario * n : 0;
            subtotal += lineaTotal;
            const parcial = fila.querySelector('[data-linea-parcial]');
            if (parcial) parcial.textContent = libro?.value ? dinero(lineaTotal) : '—';
        });
        if (resumen) {
            const isv = subtotal * ISV / 100;
            resumen.querySelector('[data-r-subtotal]').textContent = dinero(subtotal);
            resumen.querySelector('[data-r-isv]').textContent = dinero(isv);
            resumen.querySelector('[data-r-total]').textContent = dinero(subtotal + isv);
        }
    };

    contenedor.querySelector('[data-lineas-agregar]')?.addEventListener('click', () => {
        const html = plantilla.innerHTML.replaceAll('__i__', String(siguiente++));
        cuerpo.insertAdjacentHTML('beforeend', html);
        iniciarBuscadores(cuerpo.lastElementChild);
        (cuerpo.lastElementChild?.querySelector('input[type="search"]') ?? cuerpo.lastElementChild?.querySelector('select'))?.focus();
        calcular();
    });

    cuerpo.addEventListener('click', event => {
        const boton = event.target.closest('[data-lineas-quitar]');
        if (!boton) return;
        const filas = cuerpo.querySelectorAll('[data-linea]');
        const fila = boton.closest('[data-linea]');
        if (filas.length > 1) {
            fila.remove();
        } else {
            fila.querySelectorAll('select, input[name^="detalles"]').forEach(control => { control.value = control.defaultValue ?? ''; });
        }
        calcular();
    });
    cuerpo.addEventListener('input', calcular);
    cuerpo.addEventListener('change', calcular);
    calcular();
}
