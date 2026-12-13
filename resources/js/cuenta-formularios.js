// Login y registro: validación en el navegador (el servidor vuelve a validar todo), mostrar/ocultar
// contraseña, requisitos en vivo y vista previa de la imagen de perfil. Mejora progresiva.
const TIPOS = ['image/jpeg', 'image/png', 'image/webp'];
const MAX_BYTES = 2 * 1024 * 1024;
const MIN_LADO = 100;

// Los SVG no tienen la propiedad «hidden»: se usa el atributo.
const ocultar = (el, oculto) => el.toggleAttribute('hidden', oculto);

const tamano = bytes => (bytes < 1024 * 1024 ? `${Math.max(1, Math.round(bytes / 1024))} KB` : `${(bytes / 1024 / 1024).toFixed(1)} MB`);

function mostrarError(control, mensaje) {
    const caja = control.closest('[data-campo]');
    const texto = caja?.querySelector('[data-error]');
    if (!texto) return;
    texto.textContent = mensaje;
    texto.hidden = mensaje === '';
    if (mensaje) {
        control.setAttribute('aria-invalid', 'true');
        control.removeAttribute('data-valido');
    } else {
        control.removeAttribute('aria-invalid');
        if (control.type !== 'file' && control.value !== '') control.setAttribute('data-valido', '');
    }
}

const requisitos = valor => ({ len: valor.length >= 10, may: /\p{Lu}/u.test(valor), min: /\p{Ll}/u.test(valor), num: /\d/.test(valor) });

// Devuelve el mensaje de error de un control, o '' si es válido.
function validar(control, form) {
    const valor = control.type === 'file' ? '' : control.value.trim();
    const nombre = control.name;
    if (control.type === 'file') {
        const archivo = control.files[0];
        if (!archivo) return control.required ? 'Suba una imagen de perfil.' : '';
        if (!TIPOS.includes(archivo.type)) return 'La imagen debe ser JPG, PNG o WebP.';
        if (archivo.size > MAX_BYTES) return `La imagen pesa ${tamano(archivo.size)}; el máximo es 2 MB.`;
        return control.dataset.dimensiones || '';
    }
    if (control.required && valor === '') {
        return { email: 'Escriba su correo electrónico.', password: 'Escriba su contraseña.', name: 'Escriba su nombre completo.', password_confirmation: 'Repita la contraseña.' }[nombre] || 'Este campo es obligatorio.';
    }
    if (valor === '') return '';
    if (control.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(valor)) return 'Escriba un correo válido, por ejemplo nombre@correo.com.';
    if (nombre === 'telefono' && !/^[0-9+()\s-]{8,20}$/.test(valor)) return 'Escriba un teléfono válido: solo números, espacios, + - ( ), de 8 a 20 caracteres.';
    if (nombre === 'name' && valor.length < 3) return 'El nombre debe tener al menos 3 caracteres.';
    if (form.hasAttribute('data-registro')) {
        if (nombre === 'password' && !Object.values(requisitos(control.value)).every(Boolean)) return 'La contraseña no cumple los requisitos de abajo.';
        if (nombre === 'password_confirmation' && control.value !== form.elements.password.value) return 'Las contraseñas no coinciden.';
    }
    return '';
}

function iniciarContrasenas(form) {
    form.querySelectorAll('[data-ver-contrasena]').forEach(boton => {
        boton.addEventListener('click', () => {
            const entrada = document.getElementById(boton.getAttribute('aria-controls'));
            const visible = entrada.type === 'password';
            entrada.type = visible ? 'text' : 'password';
            boton.setAttribute('aria-pressed', String(visible));
            boton.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
            ocultar(boton.querySelector('[data-icono-ver]'), visible);
            ocultar(boton.querySelector('[data-icono-ocultar]'), !visible);
        });
    });
}

function iniciarRequisitos(form) {
    const lista = form.querySelector('[data-requisitos]');
    const clave = form.elements.password;
    if (!lista || !clave) return;
    const pintar = () => {
        const estado = requisitos(clave.value);
        lista.querySelectorAll('[data-req]').forEach(item => {
            const ok = estado[item.dataset.req];
            item.toggleAttribute('data-ok', ok);
            ocultar(item.querySelector('[data-req-si]'), !ok);
            ocultar(item.querySelector('[data-req-no]'), ok);
        });
    };
    clave.addEventListener('input', pintar);
    pintar();
}

function iniciarAvatar(form) {
    const caja = form.querySelector('[data-avatar]');
    if (!caja) return;
    const entrada = caja.querySelector('input[type="file"]');
    const zona = caja.querySelector('[data-zona]');
    const img = caja.querySelector('[data-avatar-img]');
    const vacio = caja.querySelector('[data-avatar-vacio]');
    const nombre = caja.querySelector('[data-avatar-nombre]');
    const detalle = caja.querySelector('[data-avatar-detalle]');
    const texto = caja.querySelector('[data-avatar-texto]');
    const quitar = caja.querySelector('[data-avatar-quitar]');
    // Imagen conservada tras un error: deja de valer al quitarla o elegir otra.
    let guardada = caja.querySelector('[data-avatar-guardada]');
    const inicial = guardada
        ? { nombre: 'Arrastre su imagen aquí o elíjala', detalle: detalle.textContent }
        : { nombre: nombre.textContent, detalle: detalle.textContent };
    const soltarGuardada = () => {
        if (!guardada) return;
        guardada.remove();
        guardada = null;
        entrada.required = true;
    };
    let url = null;

    const reiniciar = () => {
        soltarGuardada();
        if (url) URL.revokeObjectURL(url);
        url = null;
        entrada.value = '';
        delete entrada.dataset.dimensiones;
        img.hidden = true;
        img.removeAttribute('src');
        ocultar(vacio, false);
        nombre.textContent = inicial.nombre;
        detalle.textContent = inicial.detalle;
        texto.textContent = 'Elegir imagen';
        quitar.hidden = true;
    };

    const mostrar = () => {
        const archivo = entrada.files[0];
        delete entrada.dataset.dimensiones;
        if (!archivo) { reiniciar(); return; }
        soltarGuardada();
        if (url) URL.revokeObjectURL(url);
        url = URL.createObjectURL(archivo);
        img.src = url;
        img.hidden = false;
        ocultar(vacio, true);
        nombre.textContent = archivo.name;
        detalle.textContent = `${tamano(archivo.size)} · ${archivo.type.replace('image/', '').toUpperCase()}`;
        texto.textContent = 'Cambiar imagen';
        quitar.hidden = false;
        img.onload = () => {
            if (img.naturalWidth < MIN_LADO || img.naturalHeight < MIN_LADO) {
                entrada.dataset.dimensiones = `La imagen mide ${img.naturalWidth} × ${img.naturalHeight} px; el mínimo es ${MIN_LADO} × ${MIN_LADO}.`;
            }
            mostrarError(entrada, validar(entrada, form));
        };
        mostrarError(entrada, validar(entrada, form));
    };

    caja.querySelector('[data-avatar-elegir]').addEventListener('click', () => entrada.click());
    quitar.addEventListener('click', () => { reiniciar(); mostrarError(entrada, validar(entrada, form)); });
    entrada.addEventListener('change', mostrar);
    ['dragenter', 'dragover'].forEach(tipo => zona.addEventListener(tipo, e => { e.preventDefault(); zona.classList.add('ring-2', 'ring-bosque-500'); }));
    ['dragleave', 'drop'].forEach(tipo => zona.addEventListener(tipo, e => { e.preventDefault(); zona.classList.remove('ring-2', 'ring-bosque-500'); }));
    zona.addEventListener('drop', e => {
        if (!e.dataTransfer?.files.length) return;
        const datos = new DataTransfer();
        datos.items.add(e.dataTransfer.files[0]);
        entrada.files = datos.files;
        mostrar();
    });
    if (entrada.files.length) mostrar();
}

export function iniciarCuenta() {
    document.querySelectorAll('form[data-validar-cuenta]').forEach(form => {
        if (form.querySelector('[data-requisitos]')) form.setAttribute('data-registro', '');
        iniciarContrasenas(form);
        iniciarRequisitos(form);
        iniciarAvatar(form);

        const controles = () => [...form.elements].filter(c => c.name && c.type !== 'hidden' && c.type !== 'checkbox' && c.type !== 'submit');
        controles().forEach(control => {
            control.addEventListener('blur', () => { if (control.type !== 'file') mostrarError(control, validar(control, form)); });
            control.addEventListener('input', () => {
                if (control.hasAttribute('aria-invalid') || control.type === 'password') mostrarError(control, validar(control, form));
                if (control.name === 'password' && form.elements.password_confirmation?.value) mostrarError(form.elements.password_confirmation, validar(form.elements.password_confirmation, form));
            });
        });

        // Este oyente va antes que el del bloqueo «Procesando…»: si hay errores, no se envía ni se bloquea.
        form.addEventListener('submit', event => {
            let primero = null;
            controles().forEach(control => {
                const mensaje = validar(control, form);
                mostrarError(control, mensaje);
                if (mensaje && !primero) primero = control;
            });
            if (primero) {
                event.preventDefault();
                (primero.type === 'file' ? form.querySelector('[data-avatar-elegir]') : primero).focus();
            }
        });
    });
}
