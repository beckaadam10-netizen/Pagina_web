// Interacciones de la web pública. Sin JavaScript, todo sigue visible y los formularios funcionan.
const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const sinMovimiento = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Cabecera y menú móvil
const cabecera = $('.cabecera');
addEventListener('scroll', () => cabecera.classList.toggle('bajada', scrollY > 10), { passive: true });
const menu = $('.menu');
const abrirMenu = $('.abrir-menu');
const ponerMenu = (abierto) => {
    menu.classList.toggle('abierto', abierto);
    abrirMenu.setAttribute('aria-expanded', abierto);
    abrirMenu.textContent = abierto ? 'Cerrar' : 'Menú';
};
abrirMenu.addEventListener('click', () => ponerMenu(!menu.classList.contains('abierto')));
addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menu.classList.contains('abierto')) {
        ponerMenu(false);
        abrirMenu.focus();
    }
});

// Aparición al hacer scroll
const observador = new IntersectionObserver((entradas) => {
    entradas.filter((e) => e.isIntersecting).forEach((e) => {
        e.target.classList.add('visto');
        observador.unobserve(e.target);
    });
}, { threshold: .12 });
$$('[data-ver], .fases').forEach((el) => observador.observe(el));

// Módulos de un producto (pestañas, también con las flechas del teclado)
$$('.modulos').forEach((grupo) => {
    const pestanas = $$('button', grupo);
    const pantalla = document.getElementById(grupo.dataset.pantalla);
    const elegir = (indice) => {
        pestanas.forEach((p, i) => {
            p.setAttribute('aria-selected', i === indice);
            p.tabIndex = i === indice ? 0 : -1;
        });
        $$('.p-lado span', pantalla).forEach((s, i) => s.classList.toggle('activo', i === indice));
        pantalla.dataset.variante = indice + 1;
        pantalla.setAttribute('aria-labelledby', pestanas[indice].id);
        $('.p-titulo', pantalla).textContent = $('strong', pestanas[indice]).textContent;
    };
    pestanas.forEach((boton, i) => {
        boton.addEventListener('click', () => elegir(i));
        boton.addEventListener('keydown', (e) => {
            const paso = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
            if (!paso) return;
            e.preventDefault();
            const siguiente = (i + paso + pestanas.length) % pestanas.length;
            elegir(siguiente);
            pestanas[siguiente].focus();
        });
    });
});

// Al abrir un servicio se resalta la capa a la que pertenece
$$('.desplegable[data-capa]').forEach((d) => d.addEventListener('toggle', () => {
    const abierto = $('.desplegable[data-capa][open]');
    $$('.capa').forEach((c) => c.classList.toggle('activa', c.id === abierto?.dataset.capa));
}));

// Ventana de cotización, con entrada y salida
const dialogo = $('#cotizacion');
if (dialogo) {
    const cerrar = () => {
        dialogo.classList.remove('visible');
        setTimeout(() => dialogo.close(), sinMovimiento ? 0 : 260);
    };
    $$('[data-cotizar]').forEach((enlace) => enlace.addEventListener('click', (e) => {
        if (e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        const tipo = $('[name=system_type]', dialogo);
        if (tipo && enlace.dataset.cotizar) tipo.value = enlace.dataset.cotizar;
        dialogo.showModal();
        requestAnimationFrame(() => dialogo.classList.add('visible'));
    }));
    $('.cerrar', dialogo).addEventListener('click', cerrar);
    dialogo.addEventListener('cancel', (e) => { e.preventDefault(); cerrar(); });
    dialogo.addEventListener('click', (e) => e.target === dialogo && cerrar());
}

// Formularios: la validación definitiva la hace el servidor
$$('form.formulario').forEach((form) => {
    form.noValidate = true;
    const boton = $('[type=submit]', form);
    const textoBoton = boton.textContent;
    const general = $('.error-general', form);
    const campos = $$('.campo :is(input, select, textarea)', form);

    const marcar = (campo, texto) => {
        campo.setAttribute('aria-invalid', !!texto);
        $('.error', campo.closest('.campo')).textContent = texto;
    };
    const revisar = (campo) => {
        let texto = '';
        if (campo.required && !campo.value.trim()) texto = campo.tagName === 'SELECT' ? 'Elige una opción.' : 'Completa este campo.';
        else if (campo.validity.typeMismatch) texto = 'Escribe un correo como nombre@empresa.com.';
        marcar(campo, texto);
        return !texto;
    };
    const ocupado = (si) => {
        boton.setAttribute('aria-busy', si);
        boton.disabled = si;
        boton.textContent = si ? 'Enviando…' : textoBoton;
    };
    campos.forEach((c) => c.addEventListener('input', () => c.getAttribute('aria-invalid') === 'true' && revisar(c)));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        general.textContent = '';
        const malos = campos.filter((c) => !revisar(c));
        if (malos.length) return malos[0].focus();

        ocupado(true);
        try {
            const r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            const datos = await r.json().catch(() => ({}));
            if (r.ok) return confirmar(form, datos.message);
            if (r.status === 422) {
                const conError = campos.filter((c) => datos.errors?.[c.name]);
                conError.forEach((c) => marcar(c, datos.errors[c.name][0]));
                conError[0]?.focus();
            } else {
                general.textContent = {
                    419: 'La página estuvo abierta mucho tiempo. Copia tu mensaje, recárgala y vuelve a enviarlo.',
                    429: 'Enviaste varias solicitudes seguidas. Espera un minuto y vuelve a intentarlo.',
                }[r.status] ?? 'No se pudo guardar tu solicitud. Vuelve a intentarlo en unos minutos.';
            }
        } catch {
            general.textContent = 'No hay conexión. Revisa tu internet y vuelve a intentarlo.';
        }
        ocupado(false);
    });
});

function confirmar(form, mensaje) {
    const aviso = document.createElement('div');
    const titulo = document.createElement('strong');
    const texto = document.createElement('p');
    aviso.className = 'aviso';
    aviso.tabIndex = -1;
    aviso.setAttribute('role', 'status');
    titulo.textContent = 'Solicitud enviada.';
    texto.textContent = mensaje;
    aviso.append(titulo, texto);
    form.replaceWith(aviso);
    aviso.focus();
}

// Pausa las animaciones continuas que no están a la vista
const enVista = new IntersectionObserver((entradas) => {
    entradas.forEach((e) => e.target.classList.toggle('en-vista', e.isIntersecting));
});
$$('.pieza, .con-lineas, .cinta').forEach((el) => enVista.observe(el));

// Portada: la laptop va cambiando de sistema
const vistas = $$('.vista');
const fichas = $$('.fichas button');
const pausa = $('.pausa');
if (vistas.length) {
    const portada = $('.portada');
    let actual = 0;
    let detenido = sinMovimiento;
    const mostrar = (i) => {
        if (i === actual) return;
        vistas.forEach((v, n) => v.classList.toggle('sale', n === actual));
        vistas[actual].classList.remove('actual');
        void vistas[i].offsetWidth;
        vistas[i].classList.remove('sale');
        vistas[i].classList.add('actual');
        fichas.forEach((f, n) => f.setAttribute('aria-pressed', n === i));
        actual = i;
    };
    const ponerPausa = (si) => {
        detenido = si;
        document.documentElement.classList.toggle('quieto', si);
        pausa.setAttribute('aria-pressed', si);
        pausa.textContent = si ? 'Reanudar movimiento' : 'Pausar movimiento';
    };
    fichas.forEach((f, i) => f.addEventListener('click', () => {
        mostrar(i);
        ultimo = Date.now();
    }));
    pausa.addEventListener('click', () => ponerPausa(!detenido));
    let ultimo = Date.now();
    setInterval(() => {
        if (detenido || document.hidden || !portada.classList.contains('en-vista') || Date.now() - ultimo < 4200) return;
        ultimo = Date.now();
        mostrar((actual + 1) % vistas.length);
    }, 300);
}
