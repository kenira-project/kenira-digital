<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>Kelola undangan {{ $inv->names_short }}</title>
    <link rel="stylesheet" href="{{ asset('css/manage.css') }}">
</head>
<body>
<main class="wrap">
    <header>
        <p class="eyebrow">Kelola undangan</p>
        <h1>{{ $inv->names_short }}</h1>
    </header>

    @if (session('status'))
        <div class="note ok">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="note err">{{ $errors->first() }}</div>
    @endif

    <section class="card">
        <h2>Tautan undangan</h2>
        <div class="linkbox">
            <input type="text" readonly value="{{ $publicUrl }}" aria-label="Tautan undangan">
            <button type="button" data-copy="{{ $publicUrl }}">Salin</button>
        </div>
        <a class="ghost" href="{{ $publicUrl }}" target="_blank" rel="noopener">Buka undangan</a>
    </section>

    <section class="card">
        <h2>Ringkasan konfirmasi</h2>
        <div class="stats">
            <div><b>{{ $hadir }}</b><span>Hadir<br>({{ $orang }} orang)</span></div>
            <div><b>{{ $tidak }}</b><span>Tidak<br>hadir</span></div>
            <div><b>{{ $guests->count() }}</b><span>Tamu di<br>daftar</span></div>
        </div>
    </section>

    <section class="card">
        <h2>Daftar tamu</h2>
        <form class="addrow" method="POST" action="{{ route('manage.guests.store', $inv->manage_token) }}">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama tamu" maxlength="100" required>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="No. WhatsApp (boleh kosong)" inputmode="tel" maxlength="20">
            <button type="submit" class="primary">Tambah</button>
        </form>
        <p class="hint">Setiap tamu mendapat tautan khusus. Saat dibuka, nama tamu muncul di sampul undangan.</p>
                <div class="tools">
            <a class="ghost" href="{{ route('manage.sample', $inv->manage_token) }}">Unduh contoh Excel</a>
            <a class="ghost" href="{{ route('manage.export', $inv->manage_token) }}">Unduh daftar tamu</a>
        </div>

        <form class="upload" method="POST" action="{{ route('manage.import', $inv->manage_token) }}" enctype="multipart/form-data">
            @csrf
            <label for="file">Unggah daftar tamu (.xlsx atau .csv, kolom A = nama, kolom B = WhatsApp)</label>
            <input id="file" type="file" name="file" accept=".xlsx,.csv" required>
            <button type="submit" class="primary">Impor tamu</button>
        </form>
        <ul class="guests">
            @forelse ($guests as $g)
                <li>
                    <div class="gmain">
                        <strong>{{ $g['model']->name }}</strong>
                        @if ($g['rsvp'])
                            <span class="tag {{ $g['rsvp']->attendance }}">{{ $g['rsvp']->attendance === 'hadir' ? 'Hadir' : 'Tidak hadir' }}</span>
                        @else
                            <span class="tag none">Belum konfirmasi</span>
                        @endif
                    </div>
                    <div class="gacts">
                        <button type="button" data-copy="{{ $g['link'] }}">Salin tautan</button>
                        <a class="wa" href="{{ $g['wa'] }}" target="_blank" rel="noopener">Kirim WhatsApp</a>
                        <form method="POST" action="{{ route('manage.guests.destroy', [$inv->manage_token, $g['model']->id]) }}" onsubmit="return confirm('Hapus tamu ini dari daftar?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="danger">Hapus</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="empty">Belum ada tamu. Tambahkan nama tamu di atas.</li>
            @endforelse
        </ul>
    </section>

    <section class="card">
        <h2>Konfirmasi dan ucapan</h2>
        <ul class="wishes">
            @forelse ($wishes as $w)
                <li>
                    <div class="gmain">
                        <strong>{{ $w->name }}</strong>
                        <span class="tag {{ $w->attendance }}">{{ $w->attendance === 'hadir' ? 'Hadir · ' . $w->guests . ' orang' : 'Tidak hadir' }}</span>
                    </div>
                    @if ($w->message)
                        <p>{{ $w->message }}</p>
                    @endif
                    <small>{{ $w->created_at->format('d/m/Y H:i') }}</small>
                </li>
            @empty
                <li class="empty">Belum ada konfirmasi dari tamu.</li>
            @endforelse
        </ul>
    </section>

    <p class="foot">Simpan tautan halaman ini. Siapa pun yang memilikinya dapat mengelola daftar tamu.</p>
</main>

<script>
document.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
        var text = b.getAttribute('data-copy');
        var label = b.textContent;
        var done = function () { b.textContent = 'Tersalin'; setTimeout(function () { b.textContent = label; }, 1400); };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(done);
        } else {
            var t = document.createElement('textarea');
            t.value = text; document.body.appendChild(t); t.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(t);
        }
    });
});
</script>
</body>
</html>