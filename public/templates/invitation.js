/*
 * invitation.js: satu file JavaScript untuk SEMUA template undangan (Melati, Cempaka, Hening, dan seterusnya).
 * Tiap bagian hanya aktif jika elemennya ada di halaman, jadi template tidak perlu file JS sendiri.
 *
 * Elemen yang dikenali (semuanya opsional):
 *   #cover #openBtn          sampul dan tombol "Buka Undangan"
 *   #dock [data-spy]         navigasi bawah dengan penanda bagian aktif
 *   #count #countDone        hitung mundur
 *   #bgm / #yt  #musicBtn    musik (MP3 atau YouTube)
 *   #scrollBtn               gulir otomatis
 *   #bgstack .bg-layer       latar foto yang berganti, atau video latar
 *   [data-copy]              tombol salin
 *   #lightbox .gallery       perbesar foto galeri
 *   #rsvpForm #wishes        RSVP dan ucapan
 *   .reveal                  muncul halus saat digulir
 */
(function () {
  'use strict';

  var body = document.body;
  var cover = document.getElementById('cover');
  var dock = document.getElementById('dock');
  var toastEl = document.getElementById('toast');
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var scrollBtn = document.getElementById('scrollBtn');

  /* ---------- Notifikasi kecil ---------- */
  var toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.hidden = true; }, 2200);
  }

  /* ---------- Musik (file MP3 atau YouTube) ---------- */
  var audio = document.getElementById('bgm');
  var musicBtn = document.getElementById('musicBtn');
  var yt = document.getElementById('yt');
  var ytPlayer = null, ytReady = false, ytWant = false, ytStart = 0;

  function setPlaying(on) {
    if (musicBtn) musicBtn.classList.toggle('playing', on);
  }

  if (yt) {
    ytStart = parseInt(yt.getAttribute('data-start'), 10) || 0;

    // Pemutar dibuat sejak halaman dimuat (dalam keadaan berhenti) supaya
    // saat tombol "Buka Undangan" ditekan, musik bisa langsung diputar.
    window.onYouTubeIframeAPIReady = function () {
      ytPlayer = new YT.Player('ytPlayer', {
        width: '200',
        height: '200',
        videoId: yt.getAttribute('data-id'),
        playerVars: { controls: 0, disablekb: 1, playsinline: 1, rel: 0, start: ytStart },
        events: {
          onReady: function () {
            ytReady = true;
            if (ytWant) ytPlayer.playVideo();
          },
          onStateChange: function (e) {
            if (e.data === 1) setPlaying(true);            // sedang diputar
            else if (e.data === 2) setPlaying(false);      // dijeda
            else if (e.data === 0) {                       // selesai: ulang dari menit awal
              ytPlayer.seekTo(ytStart, true);
              ytPlayer.playVideo();
            }
          },
          onError: function () {                           // video tidak bisa diputar / disematkan
            setPlaying(false);
            if (musicBtn) musicBtn.hidden = true;
            ytWant = false;
          }
        }
      });
    };

    var tag = document.createElement('script');
    tag.src = 'https://www.youtube.com/iframe_api';
    document.head.appendChild(tag);
  }

  if (musicBtn) {
    musicBtn.addEventListener('click', function () {
      if (yt) {
        if (!ytReady) { ytWant = !ytWant; setPlaying(ytWant); return; }
        if (ytPlayer.getPlayerState() === 1) ytPlayer.pauseVideo();
        else ytPlayer.playVideo();
      } else if (audio) {
        if (audio.paused) {
          audio.play().then(function () { setPlaying(true); }).catch(function () {});
        } else {
          audio.pause();
          setPlaying(false);
        }
      }
    });
  }

  /* ---------- Buka undangan ---------- */
  var openBtn = document.getElementById('openBtn');
  function openInvitation() {
    if (!cover || cover.classList.contains('open')) return;
    cover.classList.add('open');
    body.classList.remove('locked');
    window.scrollTo(0, 0);
    if (dock) dock.hidden = false;
    if (musicBtn) musicBtn.hidden = false;
    if (scrollBtn) scrollBtn.hidden = false;

    if (yt) {
      ytWant = true;
      if (ytReady) ytPlayer.playVideo();                   // harus dipanggil langsung dari klik
    } else if (audio) {
      audio.play().then(function () { setPlaying(true); }).catch(function () { setPlaying(false); });
    }

    // Setelah animasi selesai, sembunyikan sampul agar tidak bisa difokus.
    setTimeout(function () { cover.hidden = true; }, reduce ? 0 : 1100);
  }
  if (openBtn) openBtn.addEventListener('click', openInvitation);

  /* ---------- Countdown ---------- */
  var count = document.getElementById('count');
  if (count) {
    var target = new Date(count.getAttribute('data-target')).getTime();
    var parts = {
      d: count.querySelector('[data-unit="d"]'),
      h: count.querySelector('[data-unit="h"]'),
      m: count.querySelector('[data-unit="m"]'),
      s: count.querySelector('[data-unit="s"]')
    };
    var done = document.getElementById('countDone');
    var pad = function (n) { return n < 10 ? '0' + n : String(n); };

    var tick = function () {
      var diff = target - Date.now();
      if (isNaN(diff) || diff <= 0) {
        parts.d.textContent = parts.h.textContent = parts.m.textContent = parts.s.textContent = '00';
        if (done && !isNaN(diff)) done.hidden = false;
        return false;
      }
      var s = Math.floor(diff / 1000);
      parts.d.textContent = pad(Math.floor(s / 86400));
      parts.h.textContent = pad(Math.floor((s % 86400) / 3600));
      parts.m.textContent = pad(Math.floor((s % 3600) / 60));
      parts.s.textContent = pad(s % 60);
      return true;
    };
    if (tick()) {
      var timer = setInterval(function () { if (!tick()) clearInterval(timer); }, 1000);
    }
  }

  /* ---------- Salin nomor rekening / alamat ---------- */
  function copyText(text) {
    if (navigator.clipboard && window.isSecureContext) {
      return navigator.clipboard.writeText(text);
    }
    return new Promise(function (resolve, reject) {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy') ? resolve() : reject(); } catch (e) { reject(e); }
      document.body.removeChild(ta);
    });
  }
  document.querySelectorAll('[data-copy]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      copyText(btn.getAttribute('data-copy'))
        .then(function () { toast('Berhasil disalin'); })
        .catch(function () { toast('Gagal menyalin, salin manual ya'); });
    });
  });

  /* ---------- Lightbox galeri ---------- */
  var lightbox = document.getElementById('lightbox');
  if (lightbox) {
    var lbImg = lightbox.querySelector('img');
    var closeLb = function () { lightbox.hidden = true; lbImg.src = ''; };
    document.querySelectorAll('.gallery figure[data-full]').forEach(function (fig) {
      var show = function () { lbImg.src = fig.getAttribute('data-full'); lightbox.hidden = false; };
      fig.addEventListener('click', show);
      fig.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); show(); } });
    });
    lightbox.addEventListener('click', function (e) { if (e.target !== lbImg) closeLb(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !lightbox.hidden) closeLb(); });
  }

  /* ---------- RSVP ---------- */
  var form = document.getElementById('rsvpForm');
  var note = document.getElementById('rsvpNote');
  function showNote(text, ok) {
    if (!note) return;
    note.textContent = text;
    note.className = 'form-note ' + (ok ? 'ok' : 'err');
    note.hidden = false;
  }
  function addWish(name, message) {
    var box = document.getElementById('wishes');
    if (!box || !message) return;
    var art = document.createElement('article');
    art.className = 'wish';
    var strong = document.createElement('strong');
    strong.textContent = name;                 // textContent: aman dari HTML yang disisipkan
    var span = document.createElement('span');
    span.textContent = 'Baru saja';
    var p = document.createElement('p');
    p.textContent = message;
    art.appendChild(strong); art.appendChild(span); art.appendChild(p);
    var title = box.querySelector('h3');
    box.insertBefore(art, title ? title.nextSibling : box.firstChild);
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      var name = form.elements.name.value.trim();
      var message = form.elements.message.value.trim();

      if (name.length < 2) {
        e.preventDefault();
        showNote('Nama minimal 2 karakter.', false);
        return;
      }
      if (message.length > 500) {
        e.preventDefault();
        showNote('Ucapan maksimal 500 karakter.', false);
        return;
      }
      if (form.elements.website && form.elements.website.value !== '') {
        e.preventDefault();                    // bot: abaikan diam-diam
        return;
      }
      if (form.hasAttribute('data-demo')) {    // mode demo: tidak mengirim ke server
        e.preventDefault();
        addWish(name, message);
        form.elements.message.value = '';
        showNote('Terima kasih! (Mode demo: data tidak dikirim ke server.)', true);
        return;
      }

      // Mode sungguhan: kirim ke server tanpa memuat ulang halaman
      e.preventDefault();
      var sendBtn = form.querySelector('button[type="submit"]');
      if (sendBtn) sendBtn.disabled = true;

      fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        credentials: 'same-origin'
      })
        .then(function (res) {
          return res.json().catch(function () { return {}; }).then(function (data) {
            return { status: res.status, data: data };
          });
        })
        .then(function (r) {
          if (r.status === 429) { showNote('Terlalu sering mengirim. Coba lagi sebentar lagi.', false); return; }
          if (r.status === 419) { showNote('Halaman sudah kedaluwarsa. Muat ulang lalu kirim lagi.', false); return; }
          if (r.status === 422) {
            var errs = r.data.errors || {};
            var first = Object.keys(errs)[0];
            showNote(first ? errs[first][0] : 'Data belum valid.', false);
            return;
          }
          if (r.status >= 200 && r.status < 300 && r.data.ok) {
            if (r.data.wish) addWish(r.data.wish.name, r.data.wish.message);
            form.elements.message.value = '';
            showNote('Terima kasih, konfirmasi Anda sudah kami terima.', true);
            return;
          }
          showNote('Gagal mengirim. Coba lagi.', false);
        })
        .catch(function () { showNote('Gagal mengirim. Periksa koneksi Anda.', false); })
        .then(function () { if (sendBtn) sendBtn.disabled = false; });
    });
  }

  /* ---------- Penanda menu aktif di navigasi bawah ---------- */
  var links = {};
  document.querySelectorAll('[data-spy]').forEach(function (a) { links[a.getAttribute('data-spy')] = a; });
  if ('IntersectionObserver' in window) {
    var spy = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting && links[en.target.id]) {
          Object.keys(links).forEach(function (k) { links[k].classList.remove('active'); });
          links[en.target.id].classList.add('active');
        }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(links).forEach(function (id) {
      var sec = document.getElementById(id);
      if (sec) spy.observe(sec);
    });
  }

  /* ---------- Muncul halus saat digulir ---------- */
  var items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && !reduce) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add('in'); });
  }
  /* ---------- Gulir otomatis ---------- */
  if (scrollBtn) {
    var autoOn = false, autoLast = 0, autoAcc = 0;
    var SPEED = 55;                                        // piksel per detik

    var autoStop = function () {
      autoOn = false;
      scrollBtn.classList.remove('on');
      scrollBtn.setAttribute('aria-pressed', 'false');
    };
    var autoStep = function (t) {
      if (!autoOn) return;
      if (!autoLast) autoLast = t;
      autoAcc += (SPEED * (t - autoLast)) / 1000;
      autoLast = t;
      var px = Math.floor(autoAcc);
      if (px > 0) { window.scrollBy(0, px); autoAcc -= px; }
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) { autoStop(); return; }
      requestAnimationFrame(autoStep);
    };

    scrollBtn.addEventListener('click', function () {
      if (autoOn) { autoStop(); return; }
      autoOn = true; autoLast = 0; autoAcc = 0;
      scrollBtn.classList.add('on');
      scrollBtn.setAttribute('aria-pressed', 'true');
      requestAnimationFrame(autoStep);
    });
    ['wheel', 'touchstart', 'keydown'].forEach(function (ev) {
      window.addEventListener(ev, function () { if (autoOn) autoStop(); }, { passive: true });
    });
  }
  /* ---------- Latar: video, atau foto yang berganti tiap bagian ---------- */
  var layers = document.querySelectorAll('#bgstack .bg-layer');
  var bgVideo = document.querySelector('#bgstack video');
  if (bgVideo) {
    if (reduce) { bgVideo.pause(); }
    else {
      var pv = bgVideo.play();
      if (pv && pv.catch) pv.catch(function () {});
    }
  } else if (layers.length > 1 && 'IntersectionObserver' in window) {
    var bgIO = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var k = parseInt(en.target.getAttribute('data-bg'), 10) || 0;
        var idx = k % layers.length;
        layers.forEach(function (l, i) { l.classList.toggle('on', i === idx); });
      });
    }, { rootMargin: '-45% 0px -45% 0px' });
    document.querySelectorAll('.sec[data-bg]').forEach(function (s) { bgIO.observe(s); });
  }
})();
