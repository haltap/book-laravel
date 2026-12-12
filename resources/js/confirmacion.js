// Confirmación con modal propio (reemplaza window.confirm). Cualquier formulario con
// data-confirmar="¿Pregunta? Detalle…" pide confirmación antes de enviarse.
// Opcionales: data-confirmar-boton="Texto del botón", data-confirmar-tono="peligro|normal".
const PELIGRO = ['eliminar', 'anular', 'cancelar', 'revocar', 'quitar'];

export function iniciarConfirmacion() {
    const dialogo = document.getElementById('confirmar');

    // Cerrar un aviso (el botón solo se muestra con JavaScript).
    document.querySelectorAll('[data-cerrar-aviso]').forEach(boton => { boton.hidden = false; });
    document.addEventListener('click', evento => {
        const boton = evento.target.closest('[data-cerrar-aviso]');
        if (!boton) return;
        boton.closest('[data-aviso]').remove();
        // El foco no se pierde: pasa al contenido principal.
        const contenido = document.getElementById('contenido');
        contenido?.setAttribute('tabindex', '-1');
        contenido?.focus({ preventScroll: true });
    });

    if (!dialogo) return;
    const si = dialogo.querySelector('[data-confirmar-si]');
    const no = dialogo.querySelector('[data-confirmar-no]');

    const preguntar = ({ mensaje, boton, tono }) => new Promise(resolver => {
        const pregunta = mensaje.indexOf('?');
        const titulo = pregunta >= 0 ? mensaje.slice(0, pregunta + 1) : mensaje;
        const detalle = pregunta >= 0 ? mensaje.slice(pregunta + 1).trim() : '';
        const verbo = (titulo.match(/^¿?(\p{L}+)/u)?.[1] ?? 'Confirmar').toLowerCase();
        const peligro = (tono ?? (PELIGRO.includes(verbo) ? 'peligro' : 'normal')) === 'peligro';

        dialogo.querySelector('[data-confirmar-titulo]').textContent = titulo;
        const textoDetalle = dialogo.querySelector('[data-confirmar-detalle]');
        textoDetalle.textContent = detalle;
        textoDetalle.hidden = !detalle;
        dialogo.querySelector('[data-confirmar-icono="peligro"]').hidden = !peligro;
        dialogo.querySelector('[data-confirmar-icono="normal"]').hidden = peligro;
        si.textContent = boton ?? verbo.charAt(0).toUpperCase() + verbo.slice(1);
        si.className = peligro ? 'boton boton-confirmar-peligro justify-center' : 'boton-primario justify-center';
        no.textContent = verbo === 'cancelar' ? 'Volver' : 'Cancelar';
        si.disabled = false;

        dialogo.returnValue = '';
        dialogo.addEventListener('close', () => resolver(dialogo.returnValue === 'si'), { once: true });
        dialogo.showModal();
        // En acciones destructivas el foco inicial va a «Cancelar» (la opción segura).
        (peligro ? no : si).focus();
    });

    si.addEventListener('click', () => { si.disabled = true; dialogo.close('si'); });
    no.addEventListener('click', () => dialogo.close('no'));
    // Clic en el fondo atenuado = cancelar (Escape lo maneja el propio <dialog>).
    dialogo.addEventListener('click', evento => { if (evento.target === dialogo) dialogo.close('no'); });

    document.addEventListener('submit', async evento => {
        const form = evento.target;
        const mensaje = form.dataset?.confirmar;
        if (!mensaje || form.dataset.confirmado) return;
        evento.preventDefault();
        const disparador = evento.submitter ?? document.activeElement;
        if (!dialogo.showModal) {
            // Navegador sin <dialog>: se conserva la confirmación básica para no perder la protección.
            if (window.confirm(mensaje)) { form.dataset.confirmado = '1'; form.requestSubmit(evento.submitter ?? undefined); }
            return;
        }
        const acepto = await preguntar({ mensaje, boton: form.dataset.confirmarBoton, tono: form.dataset.confirmarTono });
        if (acepto) {
            form.dataset.confirmado = '1';
            form.requestSubmit(evento.submitter ?? undefined);
        } else {
            disparador?.focus?.();
        }
    });

    window.addEventListener('pageshow', () => {
        document.querySelectorAll('form[data-confirmado]').forEach(form => delete form.dataset.confirmado);
    });
}
