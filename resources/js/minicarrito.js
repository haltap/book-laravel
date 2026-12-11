// Panel lateral del carrito. <dialog> ya atrapa el foco, cierra con Escape y
// devuelve el foco al botón que lo abrió. Sin JavaScript, enlaces y formularios
// siguen funcionando con recarga de página.
export function iniciarMinicarrito() {
    const panel = document.getElementById('minicarrito');
    if (!panel) return;
    const cuerpo = panel.querySelector('[data-carrito-cuerpo]');
    const aviso = panel.querySelector('[data-carrito-aviso]');
    let cambiado = false;

    const abrir = () => { if (!panel.open) panel.showModal(); };

    function avisar(texto, error = false) {
        aviso.textContent = texto;
        aviso.hidden = !texto;
        aviso.classList.toggle('text-red-800', error);
        aviso.classList.toggle('text-emerald-800', !error);
    }

    document.addEventListener('click', event => {
        if (event.target.closest('[data-abrir-carrito]')) {
            event.preventDefault();
            avisar('');
            abrir();
        } else if (event.target === panel || event.target.closest('[data-cerrar-carrito]')) {
            panel.close(); // clic en el fondo oscuro o en la X
        }
    });

    // En la página del carrito, lo cambiado en el panel obliga a refrescarla.
    panel.addEventListener('close', () => {
        if (cambiado && document.querySelector('[data-pagina-carrito]')) window.location.reload();
    });

    document.addEventListener('submit', async event => {
        const form = event.target;
        if (!form.matches('form[data-carrito]')) return;
        event.preventDefault();
        if (form.dataset.enviando) return;
        form.dataset.enviando = '1';
        const boton = event.submitter;
        const datos = new FormData(form, boton);
        try {
            const respuesta = await fetch(form.action, {
                method: 'POST',
                body: datos,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
            });
            if (respuesta.status === 422) {
                const { errors, message } = await respuesta.json();
                avisar(Object.values(errors ?? {})[0]?.[0] ?? message, true);
                abrir();
                return;
            }
            if (!respuesta.ok || respuesta.redirected) throw new Error('sin panel');
            const agregado = datos.has('libroId');
            cuerpo.innerHTML = await respuesta.text(); // Parcial Blade del mismo origen.
            cambiado = true;
            const cantidad = Number(cuerpo.firstElementChild.dataset.cantidad);
            document.querySelectorAll('[data-carrito-badge]').forEach(badge => {
                badge.textContent = cantidad;
                badge.hidden = cantidad === 0;
            });
            avisar(agregado ? 'Se agregó al carrito.' : 'Carrito actualizado.');
            if (panel.open) panel.querySelector('[data-cerrar-carrito]').focus();
            else abrir();
        } catch {
            // Sesión vencida u otro fallo: envío normal, que muestra la página que corresponda.
            form.removeAttribute('data-carrito');
            delete form.dataset.enviando;
            form.requestSubmit(boton);
        } finally {
            delete form.dataset.enviando;
        }
    });
}
