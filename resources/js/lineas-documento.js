// Agrega y quita filas de detalle en formularios de documentos (orden de venta).
// Sin JS el formulario sigue funcionando con las filas vacías que dibuja el servidor.
export function iniciarLineas(contenedor) {
    const cuerpo = contenedor.querySelector('[data-lineas-cuerpo]');
    const plantilla = contenedor.querySelector('template[data-lineas-plantilla]');
    let siguiente = cuerpo.querySelectorAll('[data-linea]').length;

    contenedor.querySelector('[data-lineas-agregar]')?.addEventListener('click', () => {
        const html = plantilla.innerHTML.replaceAll('__i__', String(siguiente++));
        cuerpo.insertAdjacentHTML('beforeend', html);
        cuerpo.lastElementChild?.querySelector('select')?.focus();
    });

    cuerpo.addEventListener('click', event => {
        const boton = event.target.closest('[data-lineas-quitar]');
        if (!boton) return;
        const filas = cuerpo.querySelectorAll('[data-linea]');
        const fila = boton.closest('[data-linea]');
        if (filas.length > 1) {
            fila.remove();
        } else {
            fila.querySelectorAll('select, input').forEach(control => { control.value = control.defaultValue ?? ''; });
        }
    });
}
