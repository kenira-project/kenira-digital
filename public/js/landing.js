(function () {
  'use strict';

  // Menu HP (buka/tutup)
  var btn = document.querySelector('.nav-toggle');
  var menu = document.getElementById('menu');
  if (btn && menu) {
    btn.addEventListener('click', function () {
      var open = menu.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    });
    menu.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        menu.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Buka menu');
      }
    });
  }

  // Bayangan pada navigasi saat halaman digulir
  var nav = document.querySelector('.nav');
  function onScroll() {
    if (nav) nav.classList.toggle('scrolled', window.scrollY > 8);
  }
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  // Tahun di footer
  var year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  // Muncul halus saat digulir (dilewati bila pengguna meminta gerak dikurangi)
  var items = document.querySelectorAll('.reveal');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }
    /* Skala pratinjau template */
  var previews = document.querySelectorAll('.tpl-live');
  function fitPreviews() {
    previews.forEach(function (box) {
      var f = box.querySelector('iframe');
      if (f) f.style.transform = 'scale(' + (box.clientWidth / 390) + ')';
    });
  }
  fitPreviews();
  window.addEventListener('resize', fitPreviews);
})();
