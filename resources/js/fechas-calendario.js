// Campos de fecha: se eligen solo con el calendario; no se escriben a mano.
// Se abre al pulsar o enfocar el campo; Supr/Retroceso lo vacían. El servidor sigue validando la fecha.
const PERMITIDAS = new Set(['Tab', 'Escape', 'Shift', 'Enter', 'F5']);

function preparar(campo) {
    if (campo.dataset.calendario) return;
    campo.dataset.calendario = '1';
    campo.classList.add('cursor-pointer');
    campo.setAttribute('inputmode', 'none');
    if (!campo.title) campo.title = 'Elija la fecha en el calendario';
    const abrir = () => { try { campo.showPicker(); } catch { /* el navegador exige un gesto del usuario */ } };

    campo.addEventListener('click', abrir);
    campo.addEventListener('keydown', evento => {
        if (evento.ctrlKey || evento.metaKey || PERMITIDAS.has(evento.key)) {
            if (evento.key === 'Enter' && campo.form && evento.target === campo) { evento.preventDefault(); abrir(); }
            return;
        }
        if (evento.key === 'Backspace' || evento.key === 'Delete') {
            evento.preventDefault();
            campo.value = '';
            campo.dispatchEvent(new Event('input', { bubbles: true }));
            campo.dispatchEvent(new Event('change', { bubbles: true }));
            return;
        }
        evento.preventDefault();
        if (evento.key === ' ' || evento.key === 'ArrowDown' || evento.key === 'ArrowUp') abrir();
    });
    campo.addEventListener('paste', evento => evento.preventDefault());
    campo.addEventListener('drop', evento => evento.preventDefault());
}

export function iniciarFechas(raiz = document) {
    raiz.querySelectorAll('input[type="date"]').forEach(preparar);
}
