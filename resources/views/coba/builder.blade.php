@php
    $brand = \App\Models\Setting::values()['brand'] ?? 'Kenira';
    $embed = request()->boolean('embed');   // dibuka di dalam jendela landing page: tanpa bilah atas
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Coba buat undangan {{ $template->name }} - {{ $brand }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/coba.css') }}?v={{ filemtime(public_path('css/coba.css')) }}">
</head>
<body class="coba {{ $embed ? 'embed' : '' }}">

@unless ($embed)
<header class="coba-top">
    <a class="coba-brand" href="{{ url('/') }}">{{ $brand }}</a>
    <span class="coba-title">Coba buat undangan &middot; {{ $template->name }}</span>
    <span class="sp"></span>
    <a href="{{ url('/#template') }}">Ganti template</a>
</header>
@endunless

<main class="coba-wrap">
    <h1>Buat undangan Anda sekarang</h1>
    <p class="muted coba-lead">Isi form di sebelah kiri, hasilnya langsung terlihat di sebelah kanan. Gratis dicoba, tanpa daftar.</p>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:18px">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="edit-grid">
        <div class="edit-form">
            <ol class="wiz-steps" id="wizSteps" aria-label="Langkah pengisian"></ol>
            <form id="invForm" class="wizard" method="POST" enctype="multipart/form-data" novalidate
                  action="{{ \Illuminate\Support\Facades\Route::has('coba.store') ? route('coba.store') : '#' }}">
                @csrf

                <div class="wiz-head">
                    <span class="wiz-badge" id="wizBadge">LANGKAH 1 DARI 7</span>
                    <p class="wiz-desc" id="wizDesc"></p>
                </div>

                @include('admin.invitations._fields', ['builder' => true])

                <div class="wiz-nav">
                    <button type="button" class="btn-sm" id="wizPrev" hidden>&larr; Kembali</button>
                    <span class="sp"></span>
                    <button type="button" class="btn" id="wizNext">Lanjut &rarr;</button>
                    @if (\Illuminate\Support\Facades\Route::has('coba.store'))
                        <button class="btn" type="submit" id="wizSubmit" hidden>Simpan dan lanjut</button>
                    @endif
                </div>
                @unless (\Illuminate\Support\Facades\Route::has('coba.store'))
                    <p class="muted wiz-soon" id="wizSoon" hidden>Tombol simpan akan aktif di langkah berikutnya.</p>
                @endunless
            </form>
        </div>

        @include('admin.invitations._preview', [
            'previewUrl'  => route('coba.preview'),
            'previewNote' => 'Ini pratinjau contoh. Isian Anda belum tersimpan sampai menekan tombol simpan.',
        ])
    </div>
</main>

<script>
(function () {
    var form = document.getElementById('invForm');
    if (!form) return;
    var steps = [].slice.call(form.querySelectorAll('.fstep'));
    var n = steps.length, cur = 0;
    var bar = document.getElementById('wizSteps');
    var badge = document.getElementById('wizBadge');
    var desc = document.getElementById('wizDesc');
    var prev = document.getElementById('wizPrev');
    var next = document.getElementById('wizNext');
    var submit = document.getElementById('wizSubmit');
    var soon = document.getElementById('wizSoon');

    var info = [
        'Pilih tema undangan dan tulis kalimat pembuka.',
        'Nama, orang tua, dan Instagram kedua mempelai.',
        'Waktu dan tempat akad, resepsi, atau acara lainnya.',
        'Rekening atau e-wallet untuk kado digital. Boleh dikosongkan.',
        'Ceritakan perjalanan Anda berdua. Boleh dikosongkan.',
        'Foto mempelai, galeri, dan musik latar dari YouTube.',
        'Kalimat penutup, lalu simpan undangan Anda.'
    ];
    var sections = ['home', 'mempelai', 'acara', 'kado', 'kisah', 'galeri', 'penutup'];

    steps.forEach(function (st, i) {
        var li = document.createElement('li');
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('data-i', i);
        b.innerHTML = '<span class="no">' + (i + 1) + '</span><span class="lb"></span>';
        b.querySelector('.lb').textContent = st.getAttribute('data-label');
        li.appendChild(b);
        bar.appendChild(li);
    });

    function validStep(i) {
        var els = steps[i].querySelectorAll('input, select, textarea');
        for (var k = 0; k < els.length; k++) {
            if (!els[k].checkValidity()) { els[k].reportValidity(); return false; }
        }
        return true;
    }

    function show(i, quiet) {
        cur = Math.max(0, Math.min(n - 1, i));
        steps.forEach(function (st, k) { st.classList.toggle('active', k === cur); });
        [].forEach.call(bar.querySelectorAll('li'), function (li, k) {
            li.classList.toggle('on', k === cur);
            li.classList.toggle('done', k < cur);
        });
        badge.textContent = 'LANGKAH ' + (cur + 1) + ' DARI ' + n;
        desc.textContent = info[cur] || '';
        prev.hidden = cur === 0;
        next.hidden = cur === n - 1;
        if (submit) submit.hidden = cur !== n - 1;
        if (soon) soon.hidden = cur !== n - 1;
        if (!quiet) {
            var top = bar.getBoundingClientRect().top + window.scrollY - 12;
            window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
        }
        document.dispatchEvent(new CustomEvent('pv:go', { detail: sections[cur] }));
    }

    next.addEventListener('click', function () { if (validStep(cur)) show(cur + 1); });
    prev.addEventListener('click', function () { show(cur - 1); });

    bar.addEventListener('click', function (e) {
        var b = e.target.closest('button[data-i]');
        if (!b) return;
        var to = parseInt(b.getAttribute('data-i'), 10);
        for (var k = cur; k < to; k++) {            // maju hanya bila langkah sebelumnya sudah valid
            if (!validStep(k)) { show(k); validStep(k); return; }
        }
        show(to);
    });

    /* Enter di kolom teks tidak mengirim form di tengah jalan: pindah ke langkah berikutnya */
    form.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter' || e.target.tagName === 'TEXTAREA' || e.target.type === 'submit' || e.target.type === 'button') return;
        e.preventDefault();
        if (cur < n - 1 && validStep(cur)) show(cur + 1);
    });

    /* Sebelum dikirim, pastikan semua langkah valid */
    form.addEventListener('submit', function (e) {
        for (var k = 0; k < n; k++) {
            if (!validStep(k)) { e.preventDefault(); show(k); validStep(k); return; }
        }
    });

    show(0, true);
})();
</script>

</body>
</html>