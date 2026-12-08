(function () {
  'use strict';

  var header = document.getElementById('site-header');
  var menuOpen = false;
  var overlayCapable = !!header && header.getAttribute('data-overlay') === 'true';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Header transparente no topo → sólido no scroll ---------- */
  function updateHeader() {
    if (!header) return;
    if (!overlayCapable) {
      header.classList.remove('is-overlay');
      return;
    }
    var y = window.scrollY || window.pageYOffset || 0;
    header.classList.toggle('is-overlay', y <= 60 && !menuOpen);
  }

  window.addEventListener('scroll', updateHeader, { passive: true });
  updateHeader();

  /* ---------- Menu mobile ---------- */
  var toggle = document.getElementById('menu-toggle');
  var mobile = document.getElementById('mobile-menu');

  function setMenu(open) {
    if (!toggle || !mobile) return;
    menuOpen = open;
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fechar menu' : 'Menu');
    mobile.hidden = !open;
    updateHeader();
  }

  if (toggle && mobile) {
    toggle.addEventListener('click', function () {
      setMenu(toggle.getAttribute('aria-expanded') !== 'true');
    });
    mobile.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        setMenu(false);
      });
    });
    window.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') setMenu(false);
    });
  }

  /* ---------- Vídeo do hero (self-host, sempre sem som) ---------- */
  var video = document.querySelector('.hero-video');
  var videoToggle = document.getElementById('video-toggle');

  if (video && videoToggle) {
    var connection = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    var saveData = !!(connection && connection.saveData);
    var isSmall = window.matchMedia('(max-width: 767px)').matches;
    var canPlay = !reduceMotion && !saveData && !isSmall;

    if (canPlay) {
      video.muted = true;
      var tryPlay = function () {
        var promise = video.play();
        if (promise && promise.catch) promise.catch(function () {});
      };
      if (video.readyState >= 2) {
        tryPlay();
      } else {
        video.addEventListener('canplay', tryPlay, { once: true });
      }

      videoToggle.hidden = false;

      var setPaused = function (paused) {
        videoToggle.classList.toggle('is-paused', paused);
        videoToggle.setAttribute('aria-label', paused ? 'Reproduzir vídeo' : 'Pausar vídeo');
      };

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
