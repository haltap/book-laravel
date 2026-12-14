import { iniciarListado } from './listado-dinamico';
import { iniciarLineas } from './lineas-documento';
import { iniciarSplash } from './splash';
import { iniciarMinicarrito } from './minicarrito';
import { iniciarConfirmacion } from './confirmacion';
import { iniciarSubidas } from './subida';
import { iniciarTema } from './tema';
import { iniciarBuscadores } from './buscador-opciones';
import { iniciarCuenta } from './cuenta-formularios';
import { iniciarFechas } from './fechas-calendario';
import { iniciarRangos } from './rango-doble';
import { iniciarGuardar } from './guardar';

iniciarGuardar();

document.querySelectorAll('form[data-list-form]').forEach(iniciarListado);
document.querySelectorAll('[data-lineas]').forEach(iniciarLineas);
iniciarFechas();
iniciarRangos();

const splash = document.getElementById('splash');
if (splash) iniciarSplash(splash);

// Facturas del cliente: imprimir o guardar como PDF desde el navegador.
document.addEventListener('click', event => {
    if (event.target.closest('[data-imprimir]')) window.print();
});

// Confirmación con modal propio antes de acciones destructivas (data-confirmar) y cierre de avisos.
iniciarConfirmacion();
iniciarSubidas();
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
    if (event.defaultPrevented || form.method !== 'post' || form.hasAttribute('data-guardar')) return;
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
        // Los botones de solo icono (salir) no tienen sitio para el texto: basta con atenuarlos.
        // El texto oculto para lectores de pantalla (.sr-only) no cuenta: es un botón de solo icono.
        const conTexto = [...boton.childNodes].some(n => !n.classList?.contains('sr-only') && n.textContent.trim() !== '');
        if (conTexto) boton.textContent = 'Procesando…';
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

// Vínculo entre ediciones: a un libro impreso solo se le ofrecen las digitales, y al revés.
document.querySelectorAll('select[data-vinculo]').forEach(select => {
    const origen = select.form.elements[select.dataset.vinculo];
    const formatos = JSON.parse(origen.dataset.formatos);
    const [vacia, ...todas] = select.options;
    const textoVacio = vacia.textContent;
    const actualizar = () => {
        const f = formatos[origen.value];
        const busca = f && f.fisico !== f.digital ? (f.fisico ? 'digital' : 'fisico') : null;
        const validas = todas.filter(o => o.dataset.edicion === busca);
        const elegida = select.value;
        if (!f) vacia.textContent = 'Elija primero el formato';
        else if (!busca) vacia.textContent = 'No aplica a este formato';
        else if (!validas.length) vacia.textContent = `No hay ediciones ${busca === 'digital' ? 'digitales' : 'impresas'} sin vincular`;
        else vacia.textContent = textoVacio;
        select.replaceChildren(vacia, ...validas);
        select.value = validas.some(o => o.value === elegida) ? elegida : '';
    };
    origen.addEventListener('change', actualizar);
    actualizar();
});

// Campos que solo aplican si otro tiene valor (el número de tomo solo con saga): se ocultan, se deshabilitan y se vacían.
document.querySelectorAll('[data-depende-de]').forEach(grupo => {
    const form = grupo.closest('form');
    const origenes = grupo.dataset.dependeDe.split(',').map(nombre => form.elements[nombre]).filter(Boolean);
    const control = grupo.querySelector('input, select, textarea');
    const actualizar = () => {
        const aplica = origenes.some(o => o.value.trim() !== '');
        grupo.hidden = !aplica;
        control.disabled = !aplica;
        if (!aplica) control.value = '';
    };
    origenes.forEach(o => { o.addEventListener('input', actualizar); o.addEventListener('change', actualizar); });
    actualizar();
});

// «Generar» (ISBN, códigos de proveedor y de categoría): pide al servidor el siguiente valor libre.
document.querySelectorAll('[data-generar]').forEach(boton => {
    const campo = document.getElementById(boton.dataset.generarDestino);
    const aviso = document.createElement('p');
    aviso.setAttribute('role', 'alert');
    aviso.className = 'mt-1 text-sm text-red-700';
    boton.parentElement.after(aviso);
    boton.addEventListener('click', async () => {
        boton.disabled = true;
        try {
            const direccion = new URL(boton.dataset.generar, window.location.origin);
            // Algunos códigos salen de otro campo (la categoría usa las letras de su nombre).
            const origen = boton.dataset.generarCon;
            if (origen) direccion.searchParams.set(origen, document.getElementById(origen)?.value ?? '');
            const respuesta = await fetch(direccion, { credentials: 'same-origin', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            if (!respuesta.ok) throw new Error();
            aviso.textContent = '';
            const datos = await respuesta.json();
            campo.value = datos.valor ?? datos.isbn;
            campo.dispatchEvent(new Event('input', { bubbles: true }));
            campo.focus();
        } catch {
            aviso.textContent = 'No se pudo generar. Intente de nuevo.';
        } finally {
            boton.disabled = false;
        }
    });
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
    // Tarjeta o efectivo: se muestra solo el panel del método elegido y los datos de tarjeta dejan de ser obligatorios.
    const metodos = form.querySelectorAll('input[name="metodo"]');
    const actualizarMetodo = () => {
        const metodo = form.querySelector('input[name="metodo"]:checked')?.value ?? 'TARJETA';
        form.querySelectorAll('[data-panel-metodo]').forEach(panel => {
            const activo = panel.dataset.panelMetodo === metodo;
            panel.hidden = !activo;
            panel.querySelectorAll('input').forEach(c => { c.disabled = !activo; });
        });
        const boton = form.querySelector('[data-pago-boton]');
        form.querySelector('[data-pago-texto]').textContent = metodo === 'EFECTIVO' ? boton.dataset.textoEfectivo : boton.dataset.textoTarjeta;
    };
    metodos.forEach(m => m.addEventListener('change', actualizarMetodo));
    actualizarMetodo();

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

// Menú del administrador: panel móvil, desplegable de catálogos (se cierra al pulsar fuera o con Esc).
(() => {
    const boton = document.querySelector('[data-menu-boton]');
    const panel = document.querySelector('[data-menu-panel]');
    const desplegable = document.querySelector('[data-desplegable]');
    if (desplegable && window.matchMedia('(max-width: 1279px)').matches && desplegable.hasAttribute('data-activo')) desplegable.open = true;
    if (boton && panel) {
        const alternar = (abrir) => {
            panel.classList.toggle('abierto', abrir);
            boton.setAttribute('aria-expanded', String(abrir));
            boton.querySelector('[data-icono-abrir]').toggleAttribute('hidden', abrir);
            boton.querySelector('[data-icono-cerrar]').toggleAttribute('hidden', !abrir);
        };
        boton.addEventListener('click', () => alternar(boton.getAttribute('aria-expanded') !== 'true'));
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { alternar(false); if (desplegable) desplegable.open = false; boton.focus(); } });
    }
    document.addEventListener('click', e => { if (desplegable?.open && !desplegable.contains(e.target) && window.matchMedia('(min-width: 1280px)').matches) desplegable.open = false; });
})();

// Catálogo: en pantallas pequeñas los filtros laterales se despliegan con un botón.
document.querySelectorAll('[data-filtros-boton]').forEach(boton => {
    const panel = document.getElementById(boton.getAttribute('aria-controls'));
    boton.addEventListener('click', () => {
        const abrir = boton.getAttribute('aria-expanded') !== 'true';
        boton.setAttribute('aria-expanded', String(abrir));
        panel?.toggleAttribute('data-abierto', abrir);
    });
});

// Saga: con más de 5 tomos, «Mostrar más» despliega el resto sin recargar la página.
document.querySelectorAll('[data-mostrar-mas]').forEach(boton => {
    const lista = document.getElementById(boton.dataset.mostrarMas);
    const aviso = boton.parentElement.querySelector('[data-mas-aviso]');
    const resto = Number(boton.dataset.resto);
    boton.addEventListener('click', () => {
        const abrir = boton.getAttribute('aria-expanded') !== 'true';
        lista.querySelectorAll('[data-tomo-extra]').forEach(li => {
            li.toggleAttribute('hidden', !abrir);
            li.classList.toggle('tomo-entrada', abrir);
        });
        boton.setAttribute('aria-expanded', String(abrir));
        boton.querySelector('[data-mas-texto]').textContent = abrir ? 'Mostrar menos' : `Mostrar más (${resto})`;
        boton.querySelector('[data-mas-icono]').classList.toggle('rotate-180', abrir);
        if (aviso) aviso.textContent = abrir ? `Se agregaron ${resto} tomos a la lista.` : `Se ocultaron ${resto} tomos.`;
    });
});

// Emitir factura: una orden con libros digitales solo se paga con tarjeta.
document.querySelectorAll('form[data-factura]').forEach(form => {
    const orden = form.elements.ordenVentaId;
    const metodo = form.elements.metodoPagoId;
    const ayuda = form.querySelector('[data-ayuda-metodo]');
    orden.addEventListener('change', () => {
        const digital = orden.selectedOptions[0]?.hasAttribute('data-digital') ?? false;
        [...metodo.options].forEach(o => { o.disabled = digital && o.value !== form.dataset.tarjeta; });
        metodo.value = digital ? form.dataset.tarjeta : form.dataset.efectivoId;
        ayuda.textContent = digital
            ? 'La orden tiene libros digitales: solo se paga con tarjeta.'
            : 'Detectado: efectivo. Las compras con tarjeta en la tienda se facturan solas.';
    });
});

// Cobro en efectivo: calcula el cambio y avisa si el efectivo no alcanza.
document.querySelectorAll('form[data-efectivo]').forEach(form => {
    const total = Number(form.dataset.total);
    const campo = form.elements.montoRecibido;
    const cambio = form.querySelector('[data-cambio]');
    const dinero = n => 'L ' + n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const actualizar = () => {
        const recibido = Number(campo.value.replace(/[^0-9.]/g, ''));
        const falta = campo.value.trim() !== '' && recibido < total;
        cambio.textContent = falta ? `Faltan ${dinero(total - recibido)}` : dinero(Math.max(recibido - total, 0));
        cambio.classList.toggle('text-red-700', falta);
    };
    // Solo números: dígitos, un punto y hasta dos decimales. Lo demás no llega a escribirse.
    const limpiar = () => {
        const [entero, ...resto] = campo.value.replace(/[^0-9.]/g, '').split('.');
        const limpio = entero.slice(0, 8) + (resto.length ? '.' + resto.join('').slice(0, 2) : '');
        if (limpio === campo.value) return;
        const cursor = Math.max(0, campo.selectionStart - (campo.value.length - limpio.length));
        campo.value = limpio;
        campo.setSelectionRange(cursor, cursor);
    };
    campo.addEventListener('input', () => { limpiar(); actualizar(); });
    limpiar();
    form.addEventListener('submit', e => {
        const recibido = Number(campo.value.replace(/[^0-9.]/g, ''));
        if (campo.value.trim() === '' || recibido < total) { e.preventDefault(); campo.setAttribute('aria-invalid', 'true'); campo.focus(); actualizar(); }
    });
});

// Mis pedidos: contraer cada pedido (o todos) para listas largas; la elección global se recuerda en este navegador.
(() => {
    const tarjetas = [...document.querySelectorAll('article[aria-labelledby^="pedido-"]')];
    if (!tarjetas.length) return;
    const clave = 'book-pedidos-compacto';
    const todos = document.querySelector('[data-pedidos-todos]');
    const poner = (tarjeta, contraer) => {
        const boton = tarjeta.querySelector('[data-pedido-alternar]');
        tarjeta.querySelector('[data-pedido-cuerpo]').hidden = contraer;
        tarjeta.querySelector('[data-pedido-detalle]').hidden = contraer;
        const resumen = tarjeta.querySelector('[data-pedido-resumen]');
        resumen.hidden = !contraer;
        resumen.classList.toggle('hidden', !contraer);
        boton.setAttribute('aria-expanded', String(!contraer));
        boton.querySelector('svg').classList.toggle('rotate-180', contraer);
        boton.querySelector('[data-pedido-alternar-texto]').textContent = `${contraer ? 'Expandir' : 'Contraer'} el pedido ${tarjeta.querySelector('h2').firstChild.textContent.trim()}`;
    };
    const estadoGlobal = (contraer) => {
        if (!todos) return;
        todos.setAttribute('aria-pressed', String(contraer));
        todos.querySelector('[data-pedidos-todos-texto]').textContent = contraer ? 'Expandir todos' : 'Contraer todos';
        todos.querySelector('[data-icono-contraer]').toggleAttribute('hidden', contraer);
        todos.querySelector('[data-icono-expandir]').toggleAttribute('hidden', !contraer);
    };
    tarjetas.forEach(t => t.querySelector('[data-pedido-alternar]').addEventListener('click', e => poner(t, e.currentTarget.getAttribute('aria-expanded') === 'true')));
    todos?.addEventListener('click', () => {
        const contraer = todos.getAttribute('aria-pressed') !== 'true';
        tarjetas.forEach(t => poner(t, contraer));
        estadoGlobal(contraer);
        try { localStorage.setItem(clave, contraer ? '1' : '0'); } catch (e) { /* sin almacenamiento */ }
    });
    let guardado = false;
    try { guardado = localStorage.getItem(clave) === '1'; } catch (e) { /* sin almacenamiento */ }
    if (guardado) { tarjetas.forEach(t => poner(t, true)); estadoGlobal(true); }
})();

// Copiar al portapapeles (correo, teléfono…) y aviso breve.
document.addEventListener('click', async event => {
    const boton = event.target.closest('[data-copiar]');
    if (!boton) return;
    const aviso = boton.querySelector('[data-copiar-aviso]');
    try {
        await navigator.clipboard.writeText(boton.dataset.copiar);
        aviso.textContent = 'Copiado';
    } catch {
        aviso.textContent = 'No se pudo copiar';
    }
    setTimeout(() => { aviso.textContent = ''; }, 2000);
});

// Menú de acciones rápidas (<details>): se cierra al pulsar fuera o con Esc.
document.addEventListener('click', event => {
    document.querySelectorAll('details[data-menu][open]').forEach(menu => {
        if (!menu.contains(event.target)) menu.open = false;
    });
});
document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('details[data-menu][open]').forEach(menu => {
        menu.open = false;
        menu.querySelector('summary').focus();
    });
});

// Total en vivo: multiplica los campos data-factor del formulario (cantidad × costo).
document.querySelectorAll('form[data-calculo]').forEach(form => {
    const salida = form.querySelector('[data-total-factores]');
    const calcular = () => {
        const total = [...form.querySelectorAll('[data-factor]')].reduce((t, campo) => t * (Number(campo.value) || 0), 1);
        salida.textContent = 'L ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };
    form.addEventListener('input', calcular);
    calcular();
});
