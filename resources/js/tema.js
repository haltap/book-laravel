// Tema claro/oscuro. El script del <head> ya aplicó la clase .dark antes de pintar (sin parpadeo);
// aquí solo se conecta el selector, se guarda la elección y se avisa a los gráficos.
const CLAVE = 'book-tema';
const raiz = document.documentElement;

export const esOscuro = () => raiz.classList.contains('dark');

function aplicar(tema, persistir) {
    raiz.classList.toggle('dark', tema === 'dark');
    if (persistir) {
        try { localStorage.setItem(CLAVE, tema); } catch { /* modo privado: solo vale esta visita */ }
    }
    document.querySelectorAll('[data-tema-alternar]').forEach(boton => {
        boton.setAttribute('aria-pressed', String(tema === 'dark'));
    });
    window.dispatchEvent(new CustomEvent('tema-cambiado', { detail: tema }));
}

export function iniciarTema() {
    document.querySelectorAll('[data-tema-alternar]').forEach(boton => {
        boton.setAttribute('aria-pressed', String(esOscuro()));
        boton.addEventListener('click', () => aplicar(esOscuro() ? 'light' : 'dark', true));
    });
}
