/* ============================================================
   AlphaLatam — Template front
   Interacciones mínimas: menú móvil, barra pegajosa, boletín,
   fecha de portada y año del footer
   ============================================================ */
(function () {
  'use strict';

  var MOBILE_QUERY = '(max-width: 820px)';

  var menuToggle = document.getElementById('menu-toggle');
  var mainnav = document.getElementById('mainnav');
  var drawer = document.getElementById('mobile-menu');
  var masthead = document.querySelector('.masthead');
  var mainLogo = document.querySelector('.masthead .logo');
  var topbar = document.querySelector('.topbar');
  var mobile = window.matchMedia(MOBILE_QUERY);

  /* ---------- Logos compactos al salir de la cabecera ---------- */
  function syncNav() {
    if (!mainnav || !masthead || !topbar || !mainLogo) return;
    var limit = topbar.getBoundingClientRect().bottom;
    mainnav.classList.toggle('is-stuck', !mobile.matches && masthead.getBoundingClientRect().bottom <= limit);
    topbar.classList.toggle('is-logo-visible', mobile.matches && mainLogo.getBoundingClientRect().bottom <= limit);
  }

  /* ---------- Menú móvil ---------- */
  if (menuToggle && mainnav && drawer) {
    var drawerContent = drawer.querySelector('.drawer-content');
    var closeButton = drawer.querySelector('.drawer-close');

    var syncLayout = function () {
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

    closeButton.addEventListener('click', function () { drawer.close(); });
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

  /* ---------- Boletín (demo) ---------- */
  var newsletter = document.querySelector('[data-newsletter]');
  if (newsletter) {
    newsletter.addEventListener('submit', function (event) {
      event.preventDefault();
      var note = document.querySelector('[data-form-note]');
      if (note) {
        note.textContent = 'Gracias. En el sitio final este formulario se conecta al servicio de boletín.';
      }
      newsletter.reset();
    });
  }

  /* ---------- Trivia / retos (demo) ---------- */
  Array.prototype.slice.call(document.querySelectorAll('[data-trivia]')).forEach(function (trivia) {
    var triviaOpts = Array.prototype.slice.call(trivia.querySelectorAll('[data-opt]'));
    var triviaNote = trivia.querySelector('[data-trivia-note]');
    var triviaKey = 'alpha-trivia-' + (trivia.getAttribute('data-trivia-id') || 'demo');
    var triviaCorrect = triviaOpts.filter(function (btn) {
      return btn.getAttribute('data-correct') === 'true';
    })[0];

    var finishTrivia = function (selected) {
      triviaOpts.forEach(function (btn) {
        btn.disabled = true;
        if (btn === triviaCorrect) btn.classList.add('is-correct');
        else if (btn === selected) btn.classList.add('is-wrong');
      });
      if (triviaNote && triviaCorrect) {
        triviaNote.textContent = selected === triviaCorrect
          ? 'Correcto: ' + triviaCorrect.textContent + '.'
          : 'La respuesta correcta es ' + triviaCorrect.textContent + '.';
      }
    };

    var previousVote = null;
    try { previousVote = window.localStorage.getItem(triviaKey); } catch (e) { /* sin almacenamiento */ }
    if (previousVote !== null) {
      var previousOpt = triviaOpts[Number(previousVote)] || null;
      finishTrivia(previousOpt);
    }

    triviaOpts.forEach(function (btn, index) {
      btn.addEventListener('click', function () {
        if (btn.disabled) return;
        try { window.localStorage.setItem(triviaKey, String(index)); } catch (e) { /* sin almacenamiento */ }
        finishTrivia(btn);
      });
    });
  });

  /* ---------- Fecha de portada ---------- */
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
      var cap = function (text) {
        return text.charAt(0).toUpperCase() + text.slice(1);
      };
      today.textContent = cap(part('weekday')) + ', ' + cap(part('month')) + ' ' + part('day') + ', ' + part('year');
    } catch (e) { /* deja la fecha estática */ }
  }

  /* ---------- Año del footer ---------- */
  var year = document.querySelector('[data-year]');
  if (year) year.textContent = String(new Date().getFullYear());
})();
