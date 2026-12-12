import { iniciarListado } from './listado-dinamico';
import { iniciarLineas } from './lineas-documento';
import { iniciarSplash } from './splash';
import { iniciarMinicarrito } from './minicarrito';
import { iniciarConfirmacion } from './confirmacion';
import { iniciarTema } from './tema';
import { iniciarBuscadores } from './buscador-opciones';
import { iniciarCuenta } from './cuenta-formularios';

document.querySelectorAll('form[data-list-form]').forEach(iniciarListado);
document.querySelectorAll('[data-lineas]').forEach(iniciarLineas);

const splash = document.getElementById('splash');
if (splash) iniciarSplash(splash);

// Facturas del cliente: imprimir o guardar como PDF desde el navegador.
document.addEventListener('click', event => {
    if (event.target.closest('[data-imprimir]')) window.print();
});

// Confirmación con modal propio antes de acciones destructivas (data-confirmar) y cierre de avisos.
iniciarConfirmacion();
iniciarTema();
iniciarBuscadores();
iniciarCuenta();

// Va antes del bloqueo «Procesando…»: el panel envía sus formularios sin recargar.
iniciarMinicarrito();

// «Limpiar»: vacía búsqueda y filtros y vuelve a la página 1. Sin JS, el enlace
// apunta al listado sin parámetros.
document.addEventListener('click', event => {
    const enlace = event.target.closest('[data-list-limpiar]');
    const form = enlace?.closest('form[data-list-form]') ?? (enlace ? document.querySelector('form[data-list-form]') : null);
    if (!form) return;
    event.preventDefault();
    for (const control of form.elements) {
        if (!control.name) continue;
        if (control.name === 'orden' && control.tagName === 'SELECT') control.selectedIndex = 0;
        else control.value = control.name === 'per_page' ? '15' : '';
    }
    form.dispatchEvent(new Event('reset'));
    form.querySelector('[name="q"]')?.focus();
});

// Mientras se envía un formulario que modifica datos, se bloquea su botón y se
// avisa «Procesando…» (evita el doble envío). El registro va después de la
// confirmación para no bloquear nada si el usuario la cancela.
document.addEventListener('submit', event => {
    const form = event.target;
    if (event.defaultPrevented || form.method !== 'post') return;
    if (form.dataset.enviando) {
        event.preventDefault();
        return;
    }
    form.dataset.enviando = '1';
    const boton = event.submitter;
    if (!boton) return;
    // En el siguiente ciclo: el navegador ya recogió los datos del formulario.
    setTimeout(() => {
        boton.dataset.texto = boton.innerHTML;
        boton.textContent = 'Procesando…';
        boton.setAttribute('aria-busy', 'true');
        boton.disabled = true;
    });
});

// Al volver con «atrás» el navegador puede restaurar la página con el botón bloqueado.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-enviando]').forEach(form => delete form.dataset.enviando);
    document.querySelectorAll('button[data-texto]').forEach(boton => {
        boton.innerHTML = boton.dataset.texto;
        boton.removeAttribute('aria-busy');
        boton.disabled = false;
        delete boton.dataset.texto;
    });
});

// Alta de libros: se muestran solo los datos del formato elegido (el servidor vuelve a validar).
document.querySelectorAll('select[data-formatos]').forEach(select => {
    const formatos = JSON.parse(select.dataset.formatos);
    const actualizar = () => {
        select.form.querySelectorAll('[data-solo]').forEach(grupo => {
            const visible = Boolean(formatos[select.value]?.[grupo.dataset.solo]);
            grupo.hidden = !visible;
            grupo.querySelectorAll('input, select, textarea').forEach(control => { control.disabled = !visible; });
        });
    };
    select.addEventListener('change', actualizar);
    actualizar();
});

// Pago simulado: da formato a la tarjeta y muestra el estado «procesando» antes de enviar.
document.querySelectorAll('form[data-pago]').forEach(form => {
    const numero = form.querySelector('#numero');
    const vence = form.querySelector('#vence');
    numero?.addEventListener('input', () => {
        numero.value = numero.value.replace(/\D/g, '').slice(0, 19).replace(/(\d{4})(?=\d)/g, '$1 ');
    });
    vence?.addEventListener('input', () => {
        const d = vence.value.replace(/\D/g, '').slice(0, 4);
        vence.value = d.length > 2 ? `${d.slice(0, 2)}/${d.slice(2)}` : d;
    });
    form.addEventListener('submit', evento => {
        if (form.dataset.listo) return;
        evento.preventDefault();
        const boton = form.querySelector('[data-pago-boton]');
        boton.disabled = true;
        form.setAttribute('aria-busy', 'true');
        form.querySelector('[data-pago-estado]').textContent = 'Procesando el pago de prueba…';
        setTimeout(() => { form.dataset.listo = '1'; form.requestSubmit(); }, 1200);
    });
});

// Selector de imagen: vista previa inmediata, validación de tipo/peso y opción de quitar.
document.querySelectorAll('[data-vista]').forEach(caja => {
    const entrada = caja.querySelector('input[type=file]');
    const img = caja.querySelector('[data-vista-img]');
    const vacio = caja.querySelector('[data-vista-vacio]');
    const quitar = caja.querySelector('[data-vista-quitar]');
    const marca = caja.querySelector('[data-vista-quitar-valor]');
    const aviso = caja.querySelector('[data-vista-aviso]');
    const original = img.dataset.actual ? img.src : null;
    let temporal = null;

    const mostrar = (url) => {
        img.hidden = !url;
        vacio.hidden = Boolean(url);
        quitar.hidden = !url;
        if (url) img.src = url;
    };

    entrada.addEventListener('change', () => {
        aviso.textContent = '';
        if (temporal) URL.revokeObjectURL(temporal);
        temporal = null;
        const archivo = entrada.files[0];
        if (!archivo) { mostrar(marca.value === '1' ? null : original); return; }
        if (!/^image\/(jpeg|png|webp)$/.test(archivo.type) || archivo.size > 5 * 1024 * 1024) {
            aviso.textContent = 'Use una imagen JPG, PNG o WebP de hasta 5 MB.';
            entrada.value = '';
            mostrar(marca.value === '1' ? null : original);
            return;
        }
        temporal = URL.createObjectURL(archivo);
        marca.value = '0';
        mostrar(temporal);
    });

    quitar.addEventListener('click', () => {
        entrada.value = '';
        marca.value = original ? '1' : '0';
        mostrar(null);
        entrada.focus();
    });
});

// Descarga de PDF: se bloquea el enlace unos segundos (evita pedir el mismo documento varias veces).
document.addEventListener('click', event => {
    const enlace = event.target.closest('[data-pdf]');
    if (!enlace) return;
    if (enlace.getAttribute('aria-disabled') === 'true') {
        event.preventDefault();
        return;
    }
    const texto = enlace.querySelector('[data-pdf-texto]');
    const original = texto?.textContent;
    enlace.setAttribute('aria-disabled', 'true');
    enlace.setAttribute('aria-busy', 'true');
    enlace.classList.add('opacity-60', 'pointer-events-none');
    if (texto) texto.textContent = 'Generando…';
    setTimeout(() => {
        enlace.removeAttribute('aria-disabled');
        enlace.removeAttribute('aria-busy');
        enlace.classList.remove('opacity-60', 'pointer-events-none');
        if (texto) texto.textContent = original;
    }, 6000);
});
