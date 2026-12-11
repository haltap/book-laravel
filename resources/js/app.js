import { iniciarListado } from './listado-dinamico';
import { iniciarLineas } from './lineas-documento';
import { iniciarSplash } from './splash';
import { iniciarMinicarrito } from './minicarrito';

document.querySelectorAll('form[data-list-form]').forEach(iniciarListado);
document.querySelectorAll('[data-lineas]').forEach(iniciarLineas);

const splash = document.getElementById('splash');
if (splash) iniciarSplash(splash);

// Facturas del cliente: imprimir o guardar como PDF desde el navegador.
document.addEventListener('click', event => {
    if (event.target.closest('[data-imprimir]')) window.print();
});

// Confirmación antes de acciones destructivas (eliminar, cancelar).
document.addEventListener('submit', event => {
    const mensaje = event.target.dataset?.confirmar;
    if (mensaje && !window.confirm(mensaje)) event.preventDefault();
});

// Va antes del bloqueo «Procesando…»: el panel envía sus formularios sin recargar.
iniciarMinicarrito();

// «Limpiar»: vacía búsqueda y filtros y vuelve a la página 1. Sin JS, el enlace
// apunta al listado sin parámetros.
document.addEventListener('click', event => {
    const enlace = event.target.closest('[data-list-limpiar]');
    const form = enlace?.closest('form[data-list-form]');
    if (!form) return;
    event.preventDefault();
    for (const control of form.elements) {
        if (!control.name) continue;
        control.value = control.name === 'per_page' ? '15' : '';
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
