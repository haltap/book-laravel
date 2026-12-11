import { iniciarListado } from './listado-dinamico';
import { iniciarLineas } from './lineas-documento';
import { iniciarSplash } from './splash';

document.querySelectorAll('form[data-list-form]').forEach(iniciarListado);
document.querySelectorAll('[data-lineas]').forEach(iniciarLineas);

const splash = document.getElementById('splash');
if (splash) iniciarSplash(splash);

// Confirmación antes de acciones destructivas (eliminar, cancelar).
document.addEventListener('submit', event => {
    const mensaje = event.target.dataset?.confirmar;
    if (mensaje && !window.confirm(mensaje)) event.preventDefault();
});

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
