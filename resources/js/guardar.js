// Corazón y lista de deseados: marca sin recargar, con un latido. Sin JavaScript el formulario se envía normal.
export function iniciarGuardar() {
    const aviso = document.querySelector('[data-guardar-aviso]');
    let reloj;

    document.addEventListener('submit', async event => {
        const form = event.target.closest('form[data-guardar]');
        if (!form) return;
        event.preventDefault();
        const boton = form.querySelector('button');
        if (boton.getAttribute('aria-busy') === 'true') return;
        boton.setAttribute('aria-busy', 'true');
        try {
            const respuesta = await fetch(form.action, {
                method: 'POST', body: new FormData(form), credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!respuesta.ok) throw new Error(respuesta.status);
            const datos = await respuesta.json();
            pintar(boton, datos.guardado);
            ['favoritos', 'deseados'].forEach(clave => {
                const contador = document.querySelector(`[data-contador="${clave}"]`);
                if (!contador) return;
                contador.textContent = datos[clave];
                contador.hidden = datos[clave] === 0;
            });
            if (aviso) {
                aviso.textContent = datos.mensaje;
                aviso.hidden = false;
                clearTimeout(reloj);
                reloj = setTimeout(() => { aviso.hidden = true; }, 3500);
            }
        } catch {
            form.submit(); // sesión vencida o dato rechazado: que lo explique la página
        } finally {
            boton.removeAttribute('aria-busy');
        }
    });
}

function pintar(boton, activo) {
    const texto = boton.querySelector('[data-guardar-texto]');
    boton.setAttribute('aria-pressed', String(activo));
    texto.textContent = activo ? texto.dataset.si : texto.dataset.no;
    boton.title = texto.textContent;
    boton.classList.remove('latido');
    if (activo) {
        void boton.offsetWidth; // reinicia la animación
        boton.classList.add('latido');
    }
}
