{{-- Jendela "Buat undangan" di atas landing page: pengunjung tidak berpindah halaman.
     Dipasang dengan @include('partials.coba-overlay') sebelum </body> di landing.blade.php.
     Tombol yang membukanya: <a href="/coba/slug" data-coba="slug">Buat</a> (tetap berfungsi sebagai tautan biasa bila JavaScript mati). --}}
<style>
.coba-overlay { position: fixed; inset: 0; z-index: 1000; background: #f4f2ee; display: flex; flex-direction: column; }
.coba-overlay[hidden] { display: none; }
.coba-bar { display: flex; align-items: center; gap: 12px; padding: 10px 16px; background: #2f5d50; color: #fff; }
.coba-bar strong { font-family: inherit; font-size: 15px; font-weight: 600; }
.coba-bar .sp { flex: 1; }
.coba-close { background: rgba(255,255,255,.16); color: #fff; border: 1px solid rgba(255,255,255,.4); border-radius: 999px; padding: 8px 16px; font-family: inherit; font-weight: 600; font-size: 14px; line-height: 1; cursor: pointer; }
.coba-close:hover { background: rgba(255,255,255,.28); }
.coba-overlay iframe { flex: 1; width: 100%; border: 0; background: #f4f2ee; }
.coba-loading { position: absolute; inset: 52px 0 0; display: grid; place-items: center; color: #667069; font: 15px system-ui, sans-serif; pointer-events: none; }
body.coba-open { overflow: hidden; }
</style>

<div class="coba-overlay" id="cobaOverlay" role="dialog" aria-modal="true" aria-label="Buat undangan" hidden>
    <div class="coba-bar">
        <strong id="cobaTitle">Buat undangan</strong>
        <span class="sp"></span>
        <button type="button" class="coba-close" id="cobaClose">&times; Tutup</button>
    </div>
    <div class="coba-loading" id="cobaLoading">Memuat...</div>
    <iframe id="cobaFrame" title="Buat undangan" src="about:blank"></iframe>
</div>

<script>
(function () {
    var box = document.getElementById('cobaOverlay');
    var frame = document.getElementById('cobaFrame');
    var loading = document.getElementById('cobaLoading');
    var closeBtn = document.getElementById('cobaClose');
    var title = document.getElementById('cobaTitle');
    if (!box || !frame) return;

    var opener = null, scrollY = 0, openedByHash = false;

    function openCoba(url, name, trigger) {
        opener = trigger || null;
        scrollY = window.scrollY;
        try { history.scrollRestoration = 'manual'; } catch (err) {}   // jangan biarkan peramban menggeser halaman saat jendela ditutup
        loading.hidden = false;
        frame.src = url + (url.indexOf('?') === -1 ? '?' : '&') + 'embed=1';
        title.textContent = name ? 'Buat undangan: ' + name : 'Buat undangan';
        box.hidden = false;
        document.body.classList.add('coba-open');
        closeBtn.focus();
    }

    function closeCoba() {
        if (box.hidden) return;
        box.hidden = true;
        frame.src = 'about:blank';
        document.body.classList.remove('coba-open');
        var back = scrollY;
        window.scrollTo(0, back);
        setTimeout(function () { window.scrollTo(0, back); try { history.scrollRestoration = 'auto'; } catch (err) {} }, 60);
        if (opener && opener.focus) opener.focus({ preventScroll: true });
    }

    frame.addEventListener('load', function () {
        if (frame.getAttribute('src') !== 'about:blank') loading.hidden = true;
    });

    document.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a[data-coba]');
        if (!a || e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) return;   // Ctrl+klik tetap membuka tab baru
        e.preventDefault();
        var card = a.closest('.tpl');
        var h3 = card && card.querySelector('h3');
        openCoba(a.getAttribute('href'), h3 ? h3.textContent.trim() : '', a);
        try { history.pushState({ coba: 1 }, '', '#buat'); openedByHash = true; } catch (err) {}
    });

    closeBtn.addEventListener('click', function () {
        // Isian di dalam jendela belum disimpan; tanya dulu agar tidak hilang tanpa sengaja.
        if (!window.confirm('Tutup jendela ini? Isian yang belum disimpan akan hilang.')) return;
        if (openedByHash && history.state && history.state.coba) { history.back(); return; }
        closeCoba();
    });
    window.addEventListener('popstate', function () { if (!box.hidden) closeCoba(); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !box.hidden) closeBtn.click();
    });
})();
</script>