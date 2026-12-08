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

  if (document.querySelector('.twitter-tweet, .embed-twitter, [data-tweet-id]')) {
    cargarScript('twitter-wjs', 'https://platform.twitter.com/widgets.js');
  }
  if (document.querySelector('.tiktok-embed, .embed-tiktok')) {
    cargarScript('tiktok-embed-js', 'https://www.tiktok.com/embed.js');
  }
  if (document.querySelector('.instagram-media, .embed-instagram') && !window.instgrm) {
    cargarScript('instagram-embed-js', 'https://www.instagram.com/embed.js');
  }
  if (document.querySelector('.reddit-embed, .embed-reddit')) {
    cargarScript('reddit-embed-js', 'https://www.redditstatic.com/comment-embed.js');
  }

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
