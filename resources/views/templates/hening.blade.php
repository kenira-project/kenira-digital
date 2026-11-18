@php
    /*
     * Template "Hening" (minimalis; latar layar penuh berupa foto atau video).
     * Membutuhkan dua variabel:
     *   $inv   = data undangan (bentuknya sama dengan template Melati/Cempaka)
     *            kunci opsional: $inv['video'] = alamat file video latar (mp4)
     *   $guest = nama tamu yang disapa di sampul
     */
    $couple = $inv['couple'];
    $events = $inv['events'];
    $first  = $events[0];

    $icons = [
        'pin'   => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'music' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'copy'  => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'cal'   => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'down'  => '<path d="M12 5v14M5 12l7 7 7-7"/>',
    ];

    /* Kumpulan foto latar: foto galeri dulu, lalu foto mempelai */
    $pool = [];
    foreach ($inv['gallery'] as $g) {
        if (! empty($g['src'])) { $pool[] = $g['src']; }
    }
    foreach ($couple as $p) {
        if (! empty($p['photo'])) { $pool[] = $p['photo']; }
    }
    $video = ! empty($inv['video']) ? $inv['video'] : null;

    $calendarUrl = fn (array $e) => 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . rawurlencode($e['name'] . ' ' . $inv['names_short'])
        . '&dates=' . date('Ymd\THis', strtotime($e['start'])) . '/' . date('Ymd\THis', strtotime($e['end']))
        . '&ctz=Asia/Jakarta'
        . '&location=' . rawurlencode($e['place'] . ', ' . $e['address']);

    $mapsLink  = fn (array $e) => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($e['maps_query']);
    $mapsEmbed = fn (array $e) => 'https://www.google.com/maps?q=' . rawurlencode($e['maps_query']) . '&output=embed';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0d0d0e">
    <title>The Wedding of {{ $inv['names_short'] }}</title>
    <meta property="og:title" content="The Wedding of {{ $inv['names_short'] }}">
    <meta property="og:description" content="Kami mengundang Anda di hari bahagia kami.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('templates/hening/hening.css') }}">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="locked">

{{-- Latar tetap: video atau foto yang berganti saat halaman digulir --}}
<div class="bgstack" id="bgstack" aria-hidden="true">
    @if ($video)
        <div class="bg-layer on">
            <video src="{{ $video }}" muted loop playsinline autoplay preload="auto" @if (count($pool)) poster="{{ $pool[0] }}" @endif></video>
        </div>
    @endif
    @foreach ($pool as $k => $src)
        <div class="bg-layer {{ (! $video && $k === 0) ? 'on' : '' }}" style="background-image:url('{{ $src }}')"></div>
    @endforeach
</div>

{{-- ================= SAMPUL ================= --}}
<section class="cover" id="cover" aria-label="Sampul undangan">
    <div class="cover-inner">
        <div class="cover-top">
            <p class="label">The Wedding of</p>
            <h1 class="names">{{ $couple[0]['nick'] }}<span>&amp;</span>{{ $couple[1]['nick'] }}</h1>
            <p class="cover-date">{{ $first['date_label'] }}</p>
        </div>
        <div class="cover-bottom">
            <p class="label">Kepada Yth.</p>
            <p class="cover-guest">{{ $guest }}</p>
            <button type="button" class="btn btn-solid" id="openBtn">Buka Undangan</button>
        </div>
    </div>
</section>

@if (! empty($inv['music_yt']))
    <div class="yt-wrap" id="yt" data-id="{{ $inv['music_yt']['id'] }}" data-start="{{ (int) $inv['music_yt']['start'] }}" aria-hidden="true"><div id="ytPlayer"></div></div>
@elseif (! empty($inv['music']))
    <audio id="bgm" src="{{ $inv['music'] }}" loop preload="none"></audio>
@endif
@if (! empty($inv['music_yt']) || ! empty($inv['music']))
    <button type="button" class="music" id="musicBtn" aria-label="Putar atau jeda musik" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['music'] !!}</svg>
    </button>
@endif
<button type="button" class="fab" id="scrollBtn" aria-label="Gulir otomatis" hidden>
    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['down'] !!}</svg>
</button>

<div class="page" id="page">

    {{-- ================= AWAL ================= --}}
    <section class="sec hero" id="home" data-bg="0">
        <p class="label reveal">Kami akan menikah</p>
        <h2 class="names reveal">{{ $couple[0]['nick'] }}<span>&amp;</span>{{ $couple[1]['nick'] }}</h2>
        <p class="hero-date reveal">{{ $first['date_label'] }}</p>
        <p class="hero-place reveal">{{ $first['place'] }}</p>
        <div class="line reveal"></div>
        <p class="opening reveal">{{ $inv['opening'] }}</p>
        @if (! empty($inv['verse']))
            <blockquote class="verse reveal">
                &ldquo;{{ $inv['verse']['text'] }}&rdquo;
                @if (! empty($inv['verse']['source']))
                    <cite>{{ $inv['verse']['source'] }}</cite>
                @endif
            </blockquote>
        @endif
    </section>

    {{-- ================= MEMPELAI ================= --}}
    <section class="sec couple" id="mempelai" data-bg="1">
        <p class="label reveal">Mempelai</p>

        @foreach ($couple as $i => $p)
            <article class="person reveal">
                @if (! empty($p['photo']))
                    <img class="avatar" src="{{ $p['photo'] }}" alt="{{ $p['full_name'] }}" loading="lazy">
                @endif
                <h3 class="p-name">{{ $p['full_name'] }}</h3>
                <p class="p-parents">{{ $p['parents'] }}</p>
                @if (! empty($p['instagram']))
                    <a class="ig" href="https://instagram.com/{{ $p['instagram'] }}" rel="noopener" target="_blank">@@{{ $p['instagram'] }}</a>
                @endif
            </article>
            @if ($i === 0)
                <p class="amp reveal" aria-hidden="true">&amp;</p>
            @endif
        @endforeach
    </section>

    {{-- ================= ACARA ================= --}}
    <section class="sec date-sec" id="acara" data-bg="2">
        <p class="label reveal">Menuju hari bahagia</p>

        <div class="count reveal" id="count" data-target="{{ $inv['countdown'] }}">
            <div><b data-unit="d">00</b><span>Hari</span></div>
            <div><b data-unit="h">00</b><span>Jam</span></div>
            <div><b data-unit="m">00</b><span>Menit</span></div>
            <div><b data-unit="s">00</b><span>Detik</span></div>
        </div>
        <p class="count-done" id="countDone" hidden>Hari bahagia telah tiba.</p>

        @foreach ($events as $ei => $e)
            <article class="event reveal">
                <h3 class="e-name">{{ $e['name'] }}</h3>
                <p class="e-date">{{ $e['date_label'] }}</p>
                <p class="e-time">{{ $e['time_label'] }}</p>
                <p class="e-place">{{ $e['place'] }}</p>
                <p class="e-addr">{{ $e['address'] }}</p>
                <a class="btn btn-sm" href="{{ $mapsLink($e) }}" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['pin'] !!}</svg>Buka Peta
                </a>
            </article>
        @endforeach

        <p class="reveal">
            <a class="btn btn-sm" href="{{ $calendarUrl($first) }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['cal'] !!}</svg>Simpan ke Kalender
            </a>
        </p>

        <div class="map reveal">
            <iframe title="Peta lokasi acara" src="{{ $mapsEmbed($first) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </section>

    {{-- ================= KISAH ================= --}}
    @if (! empty($inv['story']))
    <section class="sec story" id="kisah" data-bg="3">
        <p class="label reveal">Kisah kami</p>
        <ol class="timeline">
            @foreach ($inv['story'] as $s)
                <li class="reveal">
                    <span class="when">{{ $s['when'] }}</span>
                    <h3>{{ $s['title'] }}</h3>
                    <p>{{ $s['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>
    @endif

    {{-- ================= GALERI ================= --}}
    <section class="sec gallery-sec" id="galeri" data-bg="4">
        <p class="label reveal">Galeri</p>
        @php $wideFirst = count($inv['gallery']) % 2 === 1; @endphp
        <div class="gallery">
            @foreach ($inv['gallery'] as $gi => $g)
                @if (! empty($g['src']))
                    <figure class="reveal {{ ($gi === 0 && $wideFirst) ? 'wide' : '' }}" data-full="{{ $g['src'] }}" tabindex="0" role="button" aria-label="Perbesar {{ $g['alt'] }}">
                        <img src="{{ $g['src'] }}" alt="{{ $g['alt'] }}" loading="lazy">
                    </figure>
                @else
                    <figure class="reveal {{ ($gi === 0 && $wideFirst) ? 'wide' : '' }}"><div class="ph"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['image'] !!}</svg></div></figure>
                @endif
            @endforeach
        </div>
    </section>

    {{-- ================= KADO ================= --}}
    @if (! empty($inv['gifts']) || ! empty($inv['gift_address']))
    <section class="sec gift-sec" id="kado" data-bg="5">
        <p class="label reveal">Tanda kasih</p>
        <p class="lead reveal">Kehadiran dan doa Anda adalah hadiah terbaik. Bila ingin memberi tanda kasih, Anda dapat menggunakan salah satu cara berikut.</p>

        @foreach ($inv['gifts'] as $g)
            <article class="glass reveal">
                <p class="g-bank">{{ $g['bank'] }}</p>
                <p class="g-number">{{ $g['number'] }}</p>
                <p class="g-holder">a.n. {{ $g['holder'] }}</p>
                <button type="button" class="btn btn-sm" data-copy="{{ $g['number'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Nomor
                </button>
            </article>
        @endforeach

        @if (! empty($inv['gift_address']))
            <article class="glass reveal">
                <p class="g-bank">Kirim Kado</p>
                <p class="g-holder">{{ $inv['gift_address'] }}</p>
                <button type="button" class="btn btn-sm" data-copy="{{ $inv['gift_address'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Alamat
                </button>
            </article>
        @endif
    </section>
    @endif

    {{-- ================= RSVP ================= --}}
    <section class="sec rsvp-sec" id="rsvp" data-bg="6">
        <p class="label reveal">RSVP</p>
        <p class="lead reveal">Mohon konfirmasi kehadiran sebelum {{ $inv['rsvp_deadline'] }}.</p>

        <form class="rsvp reveal" id="rsvpForm" method="POST"
              action="{{ $inv['rsvp_url'] ?? '#' }}" @if (empty($inv['rsvp_url'])) data-demo="1" @endif novalidate>
            @if (! empty($inv['rsvp_url']))
                @csrf
            @endif
            <label for="rsvpName">Nama</label>
            <input id="rsvpName" name="name" type="text" maxlength="100" value="{{ $guest }}" required autocomplete="name">

            <fieldset>
                <legend>Kehadiran</legend>
                <label class="opt"><input type="radio" name="attendance" value="hadir" checked> Hadir</label>
                <label class="opt"><input type="radio" name="attendance" value="tidak"> Tidak hadir</label>
            </fieldset>

            <label for="rsvpGuests">Jumlah tamu</label>
            <select id="rsvpGuests" name="guests">
                <option value="1">1 orang</option>
                <option value="2">2 orang</option>
                <option value="3">3 orang</option>
                <option value="4">4 orang</option>
                <option value="5">5 orang</option>
            </select>

            <label for="rsvpMsg">Ucapan dan doa</label>
            <textarea id="rsvpMsg" name="message" rows="3" maxlength="500" placeholder="Tulis ucapan untuk kedua mempelai"></textarea>

            {{-- Kolom jebakan untuk bot: manusia tidak melihatnya, jadi harus tetap kosong --}}
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

            <button class="btn btn-solid" type="submit">Kirim</button>
            <p class="form-note" id="rsvpNote" role="status" hidden></p>
        </form>

        <div class="wishes" id="wishes">
            <h3>Ucapan dari Tamu</h3>
            @foreach ($inv['wishes'] as $w)
                <article class="wish">
                    <strong>{{ $w['name'] }}</strong>
                    <span>{{ $w['time'] }}</span>
                    <p>{{ $w['message'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="sec closing" id="penutup" data-bg="7">
        <p class="closing-text reveal">{{ $inv['closing'] }}</p>
        <div class="line reveal"></div>
        <p class="label reveal">Hormat kami</p>
        <p class="names small reveal">{{ $couple[0]['nick'] }}<span>&amp;</span>{{ $couple[1]['nick'] }}</p>
        <footer class="foot">
            <p>Dibuat dengan <a href="{{ url('/') }}">{{ $inv['brand'] }}</a></p>
        </footer>
    </section>
</div>

<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="Tutup">&times;</button>
    <img alt="" src="">
</div>

<script src="{{ asset('templates/invitation.js') }}?v={{ filemtime(public_path('templates/invitation.js')) }}" defer></script>
</body>
</html>
