// Barra de progreso al guardar un formulario que lleva un PDF: fetch no informa del
// avance de la subida, así que se envía con XMLHttpRequest. El servidor responde con la
// dirección a la que habría redirigido (ver RespuestaDeSubida) y el navegador va allí,
// con sus mensajes de éxito o de validación.
const tamano = bytes => bytes >= 1048576 ? `${(bytes / 1048576).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`;

export function iniciarSubidas() {
    document.querySelectorAll('input[type=file][accept="application/pdf"]').forEach(entrada => {
        const form = entrada.form;
        if (!form) return;
        let caja = null;
        let enviando = false;

        form.addEventListener('submit', evento => {
            if (evento.defaultPrevented || !entrada.files.length) return; // sin PDF, envío normal
            evento.preventDefault();
            if (enviando) return;
            enviando = true;
            const boton = evento.submitter ?? form.querySelector('[type=submit]');
            const original = boton.innerHTML;
            const datos = new FormData(form);
            boton.disabled = true;
            boton.textContent = 'Subiendo…';

            caja?.remove();
            caja = document.createElement('div');
            caja.className = 'subida';
            caja.innerHTML = '<div class="subida-texto"><span data-estado role="status"></span><strong data-porcentaje>0 %</strong></div>'
                + '<div class="subida-riel" role="progressbar" aria-label="Progreso de la subida" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span></span></div>';
            boton.parentElement.before(caja);
            const estado = caja.querySelector('[data-estado]');
            const porcentaje = caja.querySelector('[data-porcentaje]');
            const riel = caja.querySelector('.subida-riel');
            const archivo = entrada.files[0];
            estado.textContent = `Subiendo ${archivo.name}…`;

            const fallar = mensaje => {
                enviando = false;
                boton.disabled = false;
                boton.innerHTML = original;
                caja.classList.add('es-error');
                estado.textContent = mensaje;
                porcentaje.textContent = '';
            };

            const envio = new XMLHttpRequest();
            envio.upload.addEventListener('progress', e => {
                if (!e.lengthComputable) return;
                const hecho = Math.floor((e.loaded / e.total) * 100);
                porcentaje.textContent = `${hecho} %`;
                riel.setAttribute('aria-valuenow', String(hecho));
                riel.firstElementChild.style.width = `${hecho}%`;
                if (hecho < 100) estado.textContent = `Subiendo ${archivo.name}: ${tamano(e.loaded)} de ${tamano(e.total)}`;
            });
            envio.upload.addEventListener('load', () => {
                estado.textContent = 'Archivo recibido. Guardando el libro…';
                caja.classList.add('es-guardando');
                boton.textContent = 'Guardando…';
            });
            envio.addEventListener('load', () => {
                let destino = null;
                try { destino = JSON.parse(envio.responseText).redirigir ?? null; } catch { /* no era JSON */ }
                if (destino) window.location.assign(destino);
                else if (envio.status === 413) fallar('El archivo pesa más de lo que admite el servidor.');
                else if (envio.status === 419) fallar('La página caducó. Recárguela y vuelva a intentarlo.');
                else fallar('No se pudo guardar. Intente de nuevo.');
            });
            envio.addEventListener('error', () => fallar('Se cortó la conexión durante la subida. Intente de nuevo.'));
            envio.open('POST', form.action);
            envio.setRequestHeader('X-Subida', '1');
            envio.send(datos);
        });
    });
}
