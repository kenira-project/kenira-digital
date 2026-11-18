{{-- Panel pratinjau langsung. Variabel: $previewUrl, $previewVideoUrl (opsional), $formId (opsional), $previewNote (opsional) --}}
<aside class="pv" id="pv" data-url="{{ $previewUrl }}" data-video-url="{{ $previewVideoUrl ?? '' }}" aria-label="Pratinjau undangan">
    <div class="pv-head">
        <strong>Pratinjau</strong>
        <span class="pv-status" id="pvStatus">Memuat...</span>
        <button type="button" class="pv-cover" id="pvCover" aria-pressed="false">Lihat sampul</button>
        <button type="button" class="pv-close" id="pvClose" aria-label="Tutup pratinjau">&times;</button>
    </div>
    <div class="pv-phone"><iframe id="pvFrame" title="Pratinjau undangan" sandbox="allow-scripts allow-popups allow-popups-to-escape-sandbox"></iframe></div>
    <p class="pv-note">{{ $previewNote ?? 'Mengikuti isian Anda sebelum disimpan. Foto dan video baru ikut tampil. Musik tidak diputar di sini; musik baru baru bisa didengar setelah Simpan.' }}</p>
</aside>
</div>
<button type="button" class="pv-toggle" id="pvToggle">Lihat pratinjau</button>

<script>
(function () {
    var form = document.getElementById('{{ $formId ?? 'invForm' }}');
    var box = document.getElementById('pv');
    var frame = document.getElementById('pvFrame');
    var statusEl = document.getElementById('pvStatus');
    if (!form || !box || !frame) return;

    var url = box.getAttribute('data-url');
    var videoUrl = box.getAttribute('data-video-url');
    var videoPath = null;     // video yang baru dipilih, sudah diunggah sementara
    var photos = {};          // {0: dataUrl, 1: dataUrl} foto mempelai yang baru dipilih
    var gallery = [];         // data URL foto galeri yang baru dipilih
    var timer = null, seq = 0, ctrl = null, lastY = 0, showCover = false, lastSec = null;

    function setStatus(t) { statusEl.textContent = t; }

    /* Kecilkan foto pilihan agar kiriman ke server ringan (hanya untuk pratinjau). */
    function shrink(file) {
        return new Promise(function (resolve) {
            if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) { resolve(null); return; }
            var img = new Image();
            var u = URL.createObjectURL(file);
            img.onload = function () {
                var max = 700, k = Math.min(1, max / Math.max(img.width, img.height));
                var c = document.createElement('canvas');
                c.width = Math.max(1, Math.round(img.width * k));
                c.height = Math.max(1, Math.round(img.height * k));
                c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
                URL.revokeObjectURL(u);
                resolve(c.toDataURL('image/jpeg', 0.72));
            };
            img.onerror = function () { URL.revokeObjectURL(u); resolve(null); };
            img.src = u;
        });
    }

    function buildData() {
        var fd = new FormData(form);
        fd.delete('_method');                       // rute pratinjau memakai POST
        var drop = [];
        fd.forEach(function (v, k) { if (v instanceof File) drop.push(k); });
        drop.forEach(function (k) { fd.delete(k); }); // jangan kirim berkas asli
        Object.keys(photos).forEach(function (i) { fd.append('preview_photo[' + i + ']', photos[i]); });
        gallery.forEach(function (g) { fd.append('preview_gallery[]', g); });
        if (videoPath) fd.append('preview_video', videoPath);
        if (showCover) fd.append('show_cover', '1');
        return fd;
    }

    function refresh() {
        var my = ++seq;
        if (ctrl) ctrl.abort();
        ctrl = window.AbortController ? new AbortController() : null;
        setStatus('Memperbarui...');
        fetch(url, {
            method: 'POST',
            body: buildData(),
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
            credentials: 'same-origin',
            signal: ctrl ? ctrl.signal : undefined
        }).then(function (res) {
            if (!res.ok) throw new Error(String(res.status));
            return res.text();
        }).then(function (html) {
            if (my !== seq) return;
            frame.srcdoc = html;
            setStatus('Terbarui');
        }).catch(function (e) {
            if (e && e.name === 'AbortError') return;
            setStatus('Gagal memuat');
        });
    }

    function schedule() { clearTimeout(timer); setStatus('Menunggu...'); timer = setTimeout(refresh, 700); }

    form.addEventListener('input', schedule);
    form.addEventListener('change', function (e) {
        var t = e.target;
        if (t && t.type === 'file') return;         // ditangani di bawah
        schedule();
    });

    /* Foto mempelai */
    form.querySelectorAll('input[type=file][name^="photo["]').forEach(function (inp) {
        var idx = (inp.name.match(/\[(\d+)\]/) || [])[1];
        inp.addEventListener('change', function () {
            shrink(inp.files && inp.files[0]).then(function (d) {
                if (d) photos[idx] = d; else delete photos[idx];
                schedule();
            });
        });
    });

    /* Galeri */
    var gal = form.querySelector('input[type=file][name="gallery[]"]');
    if (gal) gal.addEventListener('change', function () {
        var files = Array.prototype.slice.call(gal.files || [], 0, 8);
        Promise.all(files.map(shrink)).then(function (list) {
            gallery = list.filter(Boolean);
            schedule();
        });
    });

    /* Video: diunggah sementara satu kali saat dipilih, lalu dipakai pratinjau */
    var vInput = form.querySelector('input[type=file][name="video"]');
    if (vInput) vInput.addEventListener('change', function () {
        var f = vInput.files && vInput.files[0];
        if (!f) { videoPath = null; schedule(); return; }
        if (f.size > 20 * 1024 * 1024) { videoPath = null; setStatus('Video lebih dari 20 MB'); return; }
        var tokenEl = form.querySelector('input[name="_token"]');
        var up = new FormData();
        up.append('video', f);
        if (tokenEl) up.append('_token', tokenEl.value);
        setStatus('Mengunggah video...');
        fetch(videoUrl, {
            method: 'POST',
            body: up,
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (res) {
            return res.json().catch(function () { return {}; }).then(function (d) { return { ok: res.ok, d: d }; });
        }).then(function (x) {
            if (x.ok && x.d.path) { videoPath = x.d.path; schedule(); return; }
            videoPath = null;
            var m = x.d && x.d.errors && x.d.errors.video;
            setStatus(m ? m[0] : 'Video gagal diunggah');
        }).catch(function () { videoPath = null; setStatus('Video gagal diunggah'); });
    });

    /* Pratinjau melompat ke bagian undangan yang sesuai dengan isian yang sedang Anda edit */
    function sectionFor(name) {
        if (/^(couple|photo)/.test(name) || name === 'names_short') return 'mempelai';
        if (/^events/.test(name)) return 'acara';
        if (/^story/.test(name)) return 'kisah';
        if (/^(gifts|gift_address)/.test(name)) return 'kado';
        if (/^gallery/.test(name)) return 'galeri';
        if (/^(opening|verse)/.test(name)) return 'home';
        if (/^rsvp_deadline/.test(name)) return 'rsvp';
        if (/^closing/.test(name)) return 'penutup';
        return null;
    }
    function goTo(id) {
        try { frame.contentWindow.postMessage({ pvGo: id }, '*'); } catch (err) {}
    }
    document.addEventListener('pv:go', function (e) {   // dikirim oleh wizard saat berpindah langkah
        if (showCover) return;
        lastSec = e.detail;
        goTo(e.detail);
    });
    form.addEventListener('focusin', function (e) {
        var sec = e.target && e.target.name ? sectionFor(e.target.name) : null;
        if (!sec || sec === lastSec || showCover) return;
        lastSec = sec;
        goTo(sec);
    });

    /* Ingat posisi gulir pratinjau supaya tidak melompat ke atas setiap kali diperbarui */
    window.addEventListener('message', function (e) {
        if (e.source === frame.contentWindow && e.data && typeof e.data.pvScroll === 'number') lastY = e.data.pvScroll;
    });
    frame.addEventListener('load', function () {
        var send = function () { try { frame.contentWindow.postMessage({ pvRestore: lastY }, '*'); } catch (err) {} };
        send(); setTimeout(send, 500);
    });

    /* Layar sempit: pratinjau jadi panel penuh yang dibuka lewat tombol */
    var coverBtn = document.getElementById('pvCover');
    if (coverBtn) coverBtn.addEventListener('click', function () {
        showCover = !showCover;
        coverBtn.setAttribute('aria-pressed', showCover ? 'true' : 'false');
        coverBtn.textContent = showCover ? 'Sembunyikan sampul' : 'Lihat sampul';
        lastY = 0;
        refresh();
    });

    var toggle = document.getElementById('pvToggle');
    var close = document.getElementById('pvClose');
    if (toggle) toggle.addEventListener('click', function () { box.classList.add('open'); refresh(); });
    if (close) close.addEventListener('click', function () { box.classList.remove('open'); });

    refresh();
})();
</script>