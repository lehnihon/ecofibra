(function () {
  'use strict';

  var header = document.getElementById('site-header');
  var menuOpen = false;

  /* ---------- Header transparente no topo → sólido no scroll ---------- */
  function updateHeader() {
    if (!header) return;
    var y = window.scrollY || window.pageYOffset || 0;
    var atTop = y <= 60;
    header.classList.toggle('is-overlay', atTop && !menuOpen);
  }

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();

  /* ---------- Menu mobile ---------- */
  var toggle = document.getElementById('menu-toggle');
  var menu = document.getElementById('mobile-menu');

  function setMenu(open) {
    if (!toggle || !menu) return;
    menuOpen = open;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Abrir menu');
    menu.classList.toggle('hidden', !open);
    updateHeader();
  }

  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });

    menu.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMenu(false);
      });
    });

    window.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setMenu(false);
    });
  }

  /* ---------- Vídeo do hero (self-host, sem som) ---------- */
  var video = document.querySelector('.hero-video');
  var videoToggle = document.getElementById('video-toggle');

  if (video && videoToggle) {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    var saveData = !!(connection && connection.saveData);
    var isSmall = window.matchMedia('(max-width: 767px)').matches;
    var canPlay = !reduceMotion && !saveData && !isSmall && !!video.getAttribute('data-src');

    if (canPlay) {
      var source = document.createElement('source');
      source.src = video.getAttribute('data-src');
      source.type = 'video/mp4';
      video.appendChild(source);

      video.addEventListener(
        'canplay',
        function playOnce() {
          video.removeEventListener('canplay', playOnce);
          var promise = video.play();
          if (promise && promise.catch) promise.catch(function () {});
        },
        { once: true }
      );

      video.load();
      videoToggle.hidden = false;

      function setPaused(paused) {
        videoToggle.classList.toggle('is-paused', paused);
        videoToggle.setAttribute('aria-label', paused ? 'Reproduzir vídeo' : 'Pausar vídeo');
      }

      videoToggle.addEventListener('click', function () {
        if (video.paused) {
          var promise = video.play();
          if (promise && promise.catch) promise.catch(function () {});
        } else {
          video.pause();
        }
      });

      video.addEventListener('play', function () {
        setPaused(false);
      });
      video.addEventListener('pause', function () {
        setPaused(true);
      });
    } else {
      videoToggle.hidden = true;
      video.style.display = 'none';
    }
  }

  /* ---------- Seletor de idioma (visual) ---------- */
  var langButtons = document.querySelectorAll('.lang-btn');

  langButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var selected = button.getAttribute('data-lang');
      langButtons.forEach(function (other) {
        other.setAttribute(
          'aria-pressed',
          other.getAttribute('data-lang') === selected ? 'true' : 'false'
        );
      });
    });
  });

  /* ---------- Reveal on scroll ---------- */
  var reveals = document.querySelectorAll('.reveal');

  if (reduceMotion || !('IntersectionObserver' in window)) {
    reveals.forEach(function (el) {
      el.classList.add('is-visible');
    });
  } else {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      },
      { rootMargin: '0px 0px -40px 0px', threshold: 0.05 }
    );

    reveals.forEach(function (el) {
      observer.observe(el);
    });
  }
})();
