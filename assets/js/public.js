/* ============================================================
   AlphaLatam — Front público (Edición Alpha)
   Menú, barras pegajosas, boletín, encuesta/reto, embeds y alertas.
   Sin dependencias.
   ============================================================ */
(function () {
  'use strict';

  var MOBILE_QUERY = '(max-width: 820px)';
  var mobile = window.matchMedia(MOBILE_QUERY);

  /* ------------------------------------------------------------
     Barras pegajosas y logo compacto
     ------------------------------------------------------------ */
  var menuToggle = document.getElementById('menu-toggle');
  var mainnav = document.getElementById('mainnav');
  var drawer = document.getElementById('mobile-menu');
  var masthead = document.querySelector('.masthead');
  var mainLogo = document.querySelector('.masthead .logo');
  var topbar = document.querySelector('.topbar');

  function syncNav() {
    if (!mainnav || !masthead || !topbar || !mainLogo) return;
    var limit = topbar.getBoundingClientRect().bottom;
    mainnav.classList.toggle('is-stuck', !mobile.matches && masthead.getBoundingClientRect().bottom <= limit);
    topbar.classList.toggle('is-logo-visible', mobile.matches && mainLogo.getBoundingClientRect().bottom <= limit);
  }

  if (menuToggle && mainnav && drawer) {
    var drawerContent = drawer.querySelector('.drawer-content');
    var closeButton = drawer.querySelector('.drawer-close');

    var syncLayout = function () {
      if (!drawerContent) return;
      if (mobile.matches) {
        drawerContent.appendChild(mainnav);
      } else {
        if (drawer.open) drawer.close();
        drawer.before(mainnav);
      }
      syncNav();
    };

    menuToggle.addEventListener('click', function () {
      if (!mobile.matches || drawer.open) return;
      drawer.showModal();
      menuToggle.setAttribute('aria-expanded', 'true');
    });

    if (closeButton) {
      closeButton.addEventListener('click', function () { drawer.close(); });
    }

    mainnav.addEventListener('click', function (event) {
      if (drawer.open && event.target.closest('a')) drawer.close();
    });

    drawer.addEventListener('click', function (event) {
      if (event.target === drawer) drawer.close();
    });

    drawer.addEventListener('close', function () {
      menuToggle.setAttribute('aria-expanded', drawer.open ? 'true' : 'false');
    });

    if (mobile.addEventListener) mobile.addEventListener('change', syncLayout);
    else mobile.addListener(syncLayout);
    syncLayout();
  }

  window.addEventListener('scroll', syncNav, { passive: true });
  window.addEventListener('resize', syncNav);
  syncNav();

  /* ------------------------------------------------------------
     Alertas de sesión
     ------------------------------------------------------------ */
  Array.prototype.forEach.call(document.querySelectorAll('[data-dismiss-alert]'), function (btn) {
    btn.addEventListener('click', function () {
      var alerta = btn.closest('.alert');
      if (alerta) alerta.remove();
    });
  });

  /* ------------------------------------------------------------
     Boletín: envío AJAX con respaldo a formulario normal
     ------------------------------------------------------------ */
  Array.prototype.forEach.call(document.querySelectorAll('[data-newsletter]'), function (form) {
    var note = form.parentElement ? form.parentElement.querySelector('[data-form-note]') : null;

    form.addEventListener('submit', function (event) {
      if (!window.fetch) return; // deja el POST normal

      event.preventDefault();

      var button = form.querySelector('button[type="submit"]');
      var original = button ? button.innerHTML : '';
      if (button) {
        button.disabled = true;
        button.innerHTML = 'Enviando…';
      }
      if (note) note.textContent = 'Enviando tu suscripción…';

      fetch(form.action, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(form),
        credentials: 'same-origin'
      })
        .then(function (respuesta) {
          return respuesta.json().catch(function () {
            return { ok: respuesta.ok, message: respuesta.ok ? 'Suscripción recibida.' : 'No se pudo completar la suscripción.' };
          });
        })
        .then(function (data) {
          if (data && data.ok) {
            if (note) note.textContent = data.message || 'Gracias por suscribirte. Recibirás el boletín diario.';
            form.reset();
          } else if (note) {
            note.textContent = (data && data.message) || 'No se pudo completar la suscripción.';
          }
        })
        .catch(function () {
          if (note) note.textContent = 'No se pudo conectar. Intenta de nuevo.';
        })
        .then(function () {
          if (button) {
            button.disabled = false;
            button.innerHTML = original;
          }
        });
    });
  });

  /* ------------------------------------------------------------
     Encuesta y reto de la comunidad
     ------------------------------------------------------------ */
  function setupPoll(poll) {
    var opts = Array.prototype.slice.call(poll.querySelectorAll('[data-opt]'));
    var note = poll.querySelector('[data-poll-note]');
    var endpoint = poll.getAttribute('data-endpoint');
    var token = poll.getAttribute('data-token') || '';
    var mode = poll.getAttribute('data-mode') || 'encuesta';
    var correctAttr = poll.getAttribute('data-correct');
    var correct = correctAttr === null || correctAttr === '' ? null : Number(correctAttr);
    var key = 'alpha-poll-' + (poll.getAttribute('data-poll-id') || 'demo');

    function leerVoto() {
      try { return window.localStorage.getItem(key); } catch (e) { return null; }
    }

    function guardarVoto(indice) {
      try { window.localStorage.setItem(key, String(indice)); } catch (e) { /* sin almacenamiento */ }
    }

    function marcar(indice, datos) {
      opts.forEach(function (btn, i) {
        btn.disabled = true;
        btn.classList.remove('is-correct', 'is-wrong');
        if (mode === 'reto' && correct !== null) {
          if (i === correct) btn.classList.add('is-correct');
          else if (i === indice) btn.classList.add('is-wrong');
        } else if (i === indice) {
          btn.classList.add('is-correct');
        }
      });

      if (!note) return;

      if (mode === 'reto') {
        if (correct !== null && opts[correct]) {
          note.textContent = indice === correct
            ? 'Correcto. La respuesta es ' + opts[correct].textContent + '.'
            : 'La respuesta correcta es ' + opts[correct].textContent + '.';
        }
        return;
      }

      if (datos && datos.opciones) {
        var total = Number(datos.total_votos || 0);
        datos.opciones.forEach(function (opcion, i) {
          if (!opts[i]) return;
          var pct = total > 0 ? Math.round((Number(opcion.votos || 0) / total) * 100) : 0;
          var marca = opts[i].querySelector('.poll-pct');
          if (!marca) {
            marca = document.createElement('span');
            marca.className = 'poll-pct';
            opts[i].appendChild(marca);
          }
          marca.textContent = pct + ' %';
        });
        note.textContent = 'Gracias por votar · ' + total + (total === 1 ? ' voto' : ' votos');
      } else {
        note.textContent = 'Ya votaste en esta encuesta.';
      }
    }

    opts.forEach(function (btn, indice) {
      btn.addEventListener('click', function () {
        if (btn.disabled) return;

        opts.forEach(function (otro) { otro.disabled = true; });
        if (note) note.textContent = 'Registrando tu voto…';

        fetch(endpoint, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: new URLSearchParams({ opcion: String(indice), _token: token }).toString(),
          credentials: 'same-origin'
        })
          .then(function (respuesta) {
            return respuesta.json().then(function (data) {
              return { ok: respuesta.ok, data: data };
            });
          })
          .then(function (resultado) {
            if (!resultado.ok || !resultado.data || resultado.data.error) {
              opts.forEach(function (otro) { otro.disabled = false; });
              if (note) note.textContent = (resultado.data && resultado.data.error) || 'No se pudo registrar el voto.';
              return;
            }
            guardarVoto(indice);
            marcar(indice, resultado.data);
          })
          .catch(function () {
            opts.forEach(function (otro) { otro.disabled = false; });
            if (note) note.textContent = 'No se pudo conectar. Intenta de nuevo.';
          });
      });
    });

    var anterior = leerVoto();
    if (anterior !== null && opts[Number(anterior)]) {
      marcar(Number(anterior), null);
    }
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-poll]'), setupPoll);

  /* ------------------------------------------------------------
     Embeds de contenido
     ------------------------------------------------------------ */
  var HOSTS_PERMITIDOS = [
    'youtube.com', 'youtube-nocookie.com', 'm.youtube.com', 'youtu.be',
    'player.vimeo.com', 'vimeo.com',
    'open.spotify.com', 'w.soundcloud.com', 'soundcloud.com',
    'platform.twitter.com', 'publish.twitter.com',
    'www.tiktok.com', 'www.instagram.com', 'facebook.com', 'www.facebook.com',
    'reddit.com', 'embed.reddit.com', 'www.reddit.com',
    'player.twitch.tv', 'twitch.tv', 'giphy.com', 'media.giphy.com'
  ];

  function hostPermitido(url, mismoOrigenPermitido) {
    try {
      var u = new URL(url, window.location.origin);
      if (mismoOrigenPermitido && u.origin === window.location.origin) return true;
      var h = u.hostname.toLowerCase();
      return HOSTS_PERMITIDOS.some(function (permitido) {
        return h === permitido || h.endsWith('.' + permitido);
      });
    } catch (e) {
      return false;
    }
  }

  Array.prototype.forEach.call(document.querySelectorAll('.post-content [data-embed-content]'), function (div) {
    var html = div.getAttribute('data-embed-content');
    if (!html) return;
    div.removeAttribute('data-embed-content');
    div.innerHTML = html;
    div.querySelectorAll('script, iframe[src], video[src], video source[src], img[src], object, embed').forEach(function (el) {
      if (el.tagName === 'SCRIPT' || el.tagName === 'OBJECT' || el.tagName === 'EMBED') {
        el.remove();
        return;
      }
      var src = el.getAttribute('src') || '';
      if (el.tagName === 'IFRAME') {
        if (!hostPermitido(src, false)) el.remove();
      } else if (!hostPermitido(src, true)) {
        el.remove();
      }
    });
  });

  function cargarScript(id, src) {
    if (document.getElementById(id)) return;
    var s = document.createElement('script');
    s.id = id;
    s.src = src;
    s.async = true;
    document.body.appendChild(s);
  }

  /* ------------------------------------------------------------
     Contenido externo: se carga solo tras un clic
     ------------------------------------------------------------ */
  var PROVEEDORES = [
    ['youtube.com', 'YouTube'], ['youtu.be', 'YouTube'], ['youtube-nocookie.com', 'YouTube'],
    ['vimeo.com', 'Vimeo'], ['spotify.com', 'Spotify'], ['soundcloud.com', 'SoundCloud'],
    ['twitter.com', 'X'], ['x.com', 'X'], ['tiktok.com', 'TikTok'],
    ['instagram.com', 'Instagram'], ['facebook.com', 'Facebook'], ['reddit.com', 'Reddit'],
    ['twitch.tv', 'Twitch'], ['giphy.com', 'Giphy'], ['dailymotion.com', 'Dailymotion'],
    ['codepen.io', 'CodePen']
  ];

  function nombreProveedor(host) {
    var h = String(host || '').toLowerCase();
    for (var i = 0; i < PROVEEDORES.length; i++) {
      var dominio = PROVEEDORES[i][0];
      if (h === dominio || h.slice(-dominio.length - 1) === '.' + dominio) {
        return PROVEEDORES[i][1];
      }
    }
    return 'el sitio externo';
  }

  function crearPuerta(nombre, alCargar) {
    var puerta = document.createElement('div');
    puerta.className = 'embed-gate';

    var kicker = document.createElement('span');
    kicker.className = 'embed-gate-kicker';
    kicker.textContent = 'Contenido externo';

    var titulo = document.createElement('p');
    titulo.className = 'embed-gate-title';
    titulo.textContent = nombre;

    var texto = document.createElement('p');
    texto.className = 'embed-gate-text';
    texto.textContent = 'Al cargarlo, ' + nombre + ' puede usar cookies y recibir datos de tu navegador.';

    var boton = document.createElement('button');
    boton.type = 'button';
    boton.className = 'embed-gate-btn';
    boton.textContent = 'Cargar contenido';
    boton.addEventListener('click', function () { alCargar(puerta); });

    puerta.appendChild(kicker);
    puerta.appendChild(titulo);
    puerta.appendChild(texto);
    puerta.appendChild(boton);
    return puerta;
  }

  function puertaIframe(iframe) {
    var src = iframe.getAttribute('src') || '';
    var url;
    try { url = new URL(src, window.location.href); } catch (e) { return; }
    if (url.origin === window.location.origin) return;

    var html = iframe.outerHTML;
    var puerta = crearPuerta(nombreProveedor(url.hostname), function (contenedor) {
      var holder = document.createElement('div');
      holder.innerHTML = html;
      if (holder.firstElementChild) contenedor.replaceWith(holder.firstElementChild);
    });
    iframe.replaceWith(puerta);
  }

  var EMBEDS_CON_SCRIPT = [
    { selector: '.twitter-tweet, .embed-twitter', nombre: 'X', id: 'twitter-wjs', src: 'https://platform.twitter.com/widgets.js', despues: function () { if (window.twttr && window.twttr.widgets) window.twttr.widgets.load(); } },
    { selector: '.tiktok-embed, .embed-tiktok', nombre: 'TikTok', id: 'tiktok-embed-js', src: 'https://www.tiktok.com/embed.js' },
    { selector: '.instagram-media, .embed-instagram', nombre: 'Instagram', id: 'instagram-embed-js', src: 'https://www.instagram.com/embed.js', despues: function () { if (window.instgrm && window.instgrm.Embeds) window.instgrm.Embeds.process(); } },
    { selector: '.reddit-embed, .embed-reddit', nombre: 'Reddit', id: 'reddit-embed-js', src: 'https://www.redditstatic.com/comment-embed.js' }
  ];

  function puertaScriptEmbeds(scope) {
    EMBEDS_CON_SCRIPT.forEach(function (def) {
      Array.prototype.forEach.call(scope.querySelectorAll(def.selector), function (el) {
        if (!el.isConnected || el.closest('.embed-gate')) return;
        var html = el.outerHTML;
        var puerta = crearPuerta(def.nombre, function (contenedor) {
          var holder = document.createElement('div');
          holder.innerHTML = html;
          if (!holder.firstElementChild) return;
          contenedor.replaceWith(holder.firstElementChild);
          cargarScript(def.id, def.src);
          if (def.despues) window.setTimeout(def.despues, 900);
        });
        el.replaceWith(puerta);
      });
    });
  }

  function protegerEmbeds(scope) {
    if (!scope || !scope.querySelectorAll) return;
    Array.prototype.forEach.call(scope.querySelectorAll('iframe[src]'), puertaIframe);
    puertaScriptEmbeds(scope);
  }

  protegerEmbeds(document);

  document.addEventListener('click', function (evento) {
    var objetivo = evento.target;
    if (!objetivo || !objetivo.closest) return;
    var boton = objetivo.closest('[data-embed-load]');
    if (!boton) return;

    evento.preventDefault();
    var puerta = boton.closest('[data-embed-gate]');
    if (!puerta) return;

    try {
      var html = decodeURIComponent(boton.getAttribute('data-embed-load') || '');
      var holder = document.createElement('div');
      holder.innerHTML = html;
      if (holder.firstElementChild) puerta.replaceWith(holder.firstElementChild);
    } catch (e) { /* deja la puerta visible */ }
  });

  /* ------------------------------------------------------------
     Copiar enlace del artículo
     ------------------------------------------------------------ */
  Array.prototype.forEach.call(document.querySelectorAll('[data-copy-link]'), function (btn) {
    btn.addEventListener('click', function () {
      var enlace = btn.getAttribute('data-copy-link') || window.location.href;
      var original = btn.textContent;

      function avisar(texto) {
        btn.textContent = texto;
        window.setTimeout(function () { btn.textContent = original; }, 2200);
      }

      function respaldo() {
        var campo = document.createElement('textarea');
        campo.value = enlace;
        campo.setAttribute('readonly', '');
        campo.style.position = 'absolute';
        campo.style.left = '-9999px';
        document.body.appendChild(campo);
        campo.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(campo);
        avisar(ok ? 'Enlace copiado' : 'Copia manual: ' + enlace);
      }

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(enlace).then(function () {
          avisar('Enlace copiado');
        }).catch(respaldo);
      } else {
        respaldo();
      }
    });
  });

  /* ------------------------------------------------------------
     Consentimiento de cookies
     ------------------------------------------------------------ */
  var consentRoot = document.querySelector('[data-cookie-root]');

  if (consentRoot) {
    var CONSENT_COOKIE = 'al_consent';
    var CONSENT_MAX_AGE = 60 * 60 * 24 * 365;
    var gaId = consentRoot.getAttribute('data-ga-id') || '';
    var adsenseClient = consentRoot.getAttribute('data-adsense-client') || '';
    var banner = consentRoot.querySelector('[data-cookie-banner]');
    var modal = consentRoot.querySelector('[data-cookie-modal]');
    var chkMedicion = consentRoot.querySelector('[data-cookie-cat="medicion"]');
    var chkPublicidad = consentRoot.querySelector('[data-cookie-cat="publicidad"]');

    function leerConsentimiento() {
      var match = document.cookie.match(/(?:^|;\s*)al_consent=([^;]+)/);
      if (!match) return null;
      var valor = decodeURIComponent(match[1]);
      var partes = /^v1\.m([01])\.a([01])\.t\d+$/.exec(valor);
      if (!partes) return null;
      return { medicion: partes[1] === '1', publicidad: partes[2] === '1' };
    }

    function guardarConsentimiento(medicion, publicidad) {
      var valor = 'v1.m' + (medicion ? '1' : '0') + '.a' + (publicidad ? '1' : '0') + '.t' + Math.floor(Date.now() / 1000);
      var cookie = CONSENT_COOKIE + '=' + valor + '; Path=/; Max-Age=' + CONSENT_MAX_AGE + '; SameSite=Lax';
      if (window.location.protocol === 'https:') cookie += '; Secure';
      document.cookie = cookie;
    }

    function cargarAnalitica() {
      if (!gaId || document.querySelector('script[data-consent-script="ga4"]')) return;
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(gaId);
      s.setAttribute('data-consent-script', 'ga4');
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      window.gtag = window.gtag || function () { window.dataLayer.push(arguments); };
      window.gtag('js', new Date());
      window.gtag('config', gaId);
    }

    function cargarPublicidad() {
      if (!adsenseClient || document.querySelector('script[data-consent-script="adsense"]')) return;
      var s = document.createElement('script');
      s.async = true;
      s.crossOrigin = 'anonymous';
      s.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' + encodeURIComponent(adsenseClient);
      s.setAttribute('data-consent-script', 'adsense');
      document.head.appendChild(s);
    }

    function aplicarConsentimiento(estado) {
      if (estado.medicion) cargarAnalitica();
      if (estado.publicidad) cargarPublicidad();
    }

    function mostrarBanner() {
      if (banner) banner.hidden = false;
    }

    function abrirPanel() {
      if (!modal) return;
      var actual = leerConsentimiento();
      if (chkMedicion) chkMedicion.checked = !!(actual && actual.medicion);
      if (chkPublicidad) chkPublicidad.checked = !!(actual && actual.publicidad);
      modal.hidden = false;
      document.body.classList.add('cookie-modal-open');
      var primero = modal.querySelector('input:not([disabled])');
      if (primero) primero.focus();
    }

    function cerrarPanel() {
      if (!modal) return;
      modal.hidden = true;
      document.body.classList.remove('cookie-modal-open');
    }

    function decidir(medicion, publicidad) {
      var anterior = leerConsentimiento();
      guardarConsentimiento(medicion, publicidad);
      if (banner) banner.hidden = true;
      cerrarPanel();

      if (anterior && ((anterior.medicion && !medicion) || (anterior.publicidad && !publicidad))) {
        window.location.reload();
        return;
      }

      aplicarConsentimiento({ medicion: medicion, publicidad: publicidad });
    }

    var inicial = leerConsentimiento();
    if (inicial) {
      aplicarConsentimiento(inicial);
    } else {
      mostrarBanner();
    }

    document.addEventListener('click', function (evento) {
      var objetivo = evento.target;
      if (!objetivo || !objetivo.closest) return;

      if (objetivo.closest('[data-cookie-accept]')) {
        evento.preventDefault();
        decidir(true, true);
        return;
      }

      if (objetivo.closest('[data-cookie-reject]')) {
        evento.preventDefault();
        decidir(false, false);
        return;
      }

      if (objetivo.closest('[data-cookie-configure], [data-cookie-settings]')) {
        evento.preventDefault();
        if (banner) banner.hidden = true;
        abrirPanel();
        return;
      }

      if (objetivo.closest('[data-cookie-save]')) {
        evento.preventDefault();
        decidir(!!(chkMedicion && chkMedicion.checked), !!(chkPublicidad && chkPublicidad.checked));
        return;
      }

      if (objetivo.closest('[data-cookie-close]')) {
        evento.preventDefault();
        cerrarPanel();
      }
    });

    document.addEventListener('keydown', function (evento) {
      if (evento.key === 'Escape' && modal && !modal.hidden) cerrarPanel();
    });
  }

  /* ------------------------------------------------------------
     Fecha de portada y año del footer (respaldo si no vienen del servidor)
     ------------------------------------------------------------ */
  var today = document.querySelector('[data-today]');
  if (today) {
    try {
      var parts = new Intl.DateTimeFormat('es', {
        weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
      }).formatToParts(new Date());
      var part = function (type) {
        for (var i = 0; i < parts.length; i++) {
          if (parts[i].type === type) return parts[i].value;
        }
        return '';
      };
      var cap = function (text) { return text.charAt(0).toUpperCase() + text.slice(1); };
      today.textContent = cap(part('weekday')) + ', ' + cap(part('month')) + ' ' + part('day') + ', ' + part('year');
    } catch (e) { /* deja la fecha del servidor */ }
  }

  var year = document.querySelector('[data-year]');
  if (year) year.textContent = String(new Date().getFullYear());
})();
