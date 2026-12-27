// Interacciones de las maquetas. Nada de esto envía ni guarda datos.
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
menu.addEventListener('click', (e) => e.target.closest('a') && ponerMenu(false));
addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && menu.classList.contains('abierto')) { ponerMenu(false); abrirMenu.focus(); }
});

// Aparición al hacer scroll
const observador = new IntersectionObserver((entradas) => {
  entradas.filter((e) => e.isIntersecting).forEach((e) => {
    e.target.classList.add('visto');
    observador.unobserve(e.target);
  });
}, { threshold: .12 });
$$('[data-ver], .fases').forEach((el) => observador.observe(el));

// Módulos del producto (pestañas con flechas del teclado)
$$('.modulos').forEach((grupo) => {
  const pestanas = $$('button', grupo);
  const pantalla = $('#pantalla-modulos');
  const elegir = (b) => {
    pestanas.forEach((p) => { p.setAttribute('aria-selected', p === b); p.tabIndex = p === b ? 0 : -1; });
    pantalla.dataset.modulo = b.dataset.modulo;
    $('.p-titulo', pantalla).textContent = $('strong', b).textContent;
    pantalla.setAttribute('aria-labelledby', b.id);
  };
  pestanas.forEach((b, i) => {
    b.addEventListener('click', () => elegir(b));
    b.addEventListener('keydown', (e) => {
      const paso = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
      if (!paso) return;
      e.preventDefault();
      const otra = pestanas[(i + paso + pestanas.length) % pestanas.length];
      elegir(otra); otra.focus();
    });
  });
});

// Servicios: al abrir uno se resalta la capa a la que pertenece
$$('.desplegable[data-capa]').forEach((d) => d.addEventListener('toggle', () => {
  const abierto = $('.desplegable[data-capa][open]');
  $$('.capa').forEach((c) => c.classList.toggle('activa', c.id === abierto?.dataset.capa));
}));

// Ventana de cotización con entrada y salida
const dialogo = $('#cotizacion');
if (dialogo) {
  const abrir = () => {
    if (dialogo.open) return;
    dialogo.showModal();
    requestAnimationFrame(() => dialogo.classList.add('visible'));
  };
  const cerrar = () => {
    dialogo.classList.remove('visible');
    setTimeout(() => dialogo.close(), sinMovimiento ? 0 : 260);
  };
  $$('[data-cotizar]').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); abrir(); }));
  $('.cerrar', dialogo).addEventListener('click', cerrar);
  dialogo.addEventListener('cancel', (e) => { e.preventDefault(); cerrar(); });
  dialogo.addEventListener('click', (e) => e.target === dialogo && cerrar());
  if (location.hash === '#cotizar') abrir();
}

// Formularios: validación, carga y confirmación simuladas
const mensaje = (campo) => {
  if (campo.validity.valueMissing) return campo.tagName === 'SELECT' ? 'Elige una opción.' : 'Completa este campo.';
  if (campo.validity.typeMismatch) return 'Escribe un correo como nombre@empresa.com.';
  return '';
};
$$('form').forEach((form) => {
  const campos = $$('input, select, textarea', form);
  const revisar = (c) => {
    const texto = mensaje(c);
    c.setAttribute('aria-invalid', !!texto);
    const salida = $('.error', c.closest('.campo'));
    if (salida) { salida.id ||= `error-${c.id}`; c.setAttribute('aria-describedby', salida.id); salida.textContent = texto; }
    return !texto;
  };
  campos.forEach((c) => c.addEventListener('input', () => c.getAttribute('aria-invalid') === 'true' && revisar(c)));
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const malos = campos.filter((c) => !revisar(c));
    if (malos.length) return malos[0].focus();
    const boton = $('[type=submit]', form);
    boton.setAttribute('aria-busy', 'true');
    boton.textContent = 'Enviando…';
    setTimeout(() => {
      const aviso = document.createElement('div');
      aviso.className = 'aviso';
      aviso.tabIndex = -1;
      aviso.setAttribute('role', 'status');
      aviso.innerHTML = '<strong>Solicitud enviada.</strong><p>Así se verá la confirmación. Esto es una maqueta: no se guardó ni se envió ningún dato.</p>';
      form.replaceWith(aviso);
      aviso.focus();
    }, 900);
  });
});
