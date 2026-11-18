@php
    /*
     * Template "Melati".
     * Membutuhkan dua variabel:
     *   $inv   = data undangan (lihat App\Support\DemoInvitation untuk bentuknya)
     *   $guest = nama tamu yang disapa di sampul
     */
    $couple = $inv['couple'];
    $events = $inv['events'];
    $first  = $events[0];

    $icons = [
        'home'    => '<path d="m3 11 9-8 9 8"/><path d="M5 10v10h14V10"/>',
        'heart'   => '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/>',
        'calendar'=> '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'gift'    => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
        'message' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
        'pin'     => '<path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'music'   => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'image'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'copy'    => '<rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>',
        'cal-add' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M12 14v4M10 16h4"/>',
    ];

    /* Tautan "Tambah ke Kalender" (Google Calendar) */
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
    <meta name="theme-color" content="#5b7a64">
    <title>The Wedding of {{ $inv['names_short'] }}</title>
    <meta property="og:title" content="The Wedding of {{ $inv['names_short'] }}">
    <meta property="og:description" content="Kami mengundang Anda di hari bahagia kami.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Great+Vibes&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('templates/melati/melati.css') }}">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="locked">

{{-- Gambar bunga dan pembatas yang dipakai ulang --}}
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
    <defs>
        <symbol id="sprig" viewBox="0 0 160 240">
            <path d="M20 236 C 40 170, 55 120, 112 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <g fill="currentColor" opacity=".88">
                <ellipse cx="36" cy="192" rx="17" ry="6" transform="rotate(-35 36 192)"/>
                <ellipse cx="64" cy="168" rx="17" ry="6" transform="rotate(38 64 168)"/>
                <ellipse cx="58" cy="136" rx="16" ry="5.5" transform="rotate(-40 58 136)"/>
                <ellipse cx="88" cy="108" rx="16" ry="5.5" transform="rotate(34 88 108)"/>
                <ellipse cx="86" cy="76" rx="14" ry="5" transform="rotate(-44 86 76)"/>
                <ellipse cx="110" cy="52" rx="13" ry="4.5" transform="rotate(30 110 52)"/>
            </g>
            <g transform="translate(44 150)">
                <g style="fill:var(--blush)">
                    <circle cx="0" cy="-8" r="6.5"/><circle cx="7.6" cy="-2.5" r="6.5"/><circle cx="4.7" cy="6.5" r="6.5"/>
                    <circle cx="-4.7" cy="6.5" r="6.5"/><circle cx="-7.6" cy="-2.5" r="6.5"/>
                </g>
                <circle r="3.2" style="fill:var(--gold)"/>
            </g>
            <g transform="translate(102 86) scale(.85)">
                <g style="fill:var(--blush)">
                    <circle cx="0" cy="-8" r="6.5"/><circle cx="7.6" cy="-2.5" r="6.5"/><circle cx="4.7" cy="6.5" r="6.5"/>
                    <circle cx="-4.7" cy="6.5" r="6.5"/><circle cx="-7.6" cy="-2.5" r="6.5"/>
                </g>
                <circle r="3.2" style="fill:var(--gold)"/>
            </g>
            <g transform="translate(128 28) scale(.7)">
                <g style="fill:var(--blush)">
                    <circle cx="0" cy="-8" r="6.5"/><circle cx="7.6" cy="-2.5" r="6.5"/><circle cx="4.7" cy="6.5" r="6.5"/>
                    <circle cx="-4.7" cy="6.5" r="6.5"/><circle cx="-7.6" cy="-2.5" r="6.5"/>
                </g>
                <circle r="3.2" style="fill:var(--gold)"/>
            </g>
        </symbol>

        <symbol id="divider" viewBox="0 0 140 18">
            <path d="M4 9h48M88 9h48" stroke="currentColor" stroke-width="1" stroke-linecap="round" fill="none" opacity=".6"/>
            <g transform="translate(70 9)">
                <g style="fill:var(--blush)">
                    <circle cx="0" cy="-4.2" r="3.4"/><circle cx="4" cy="-1.3" r="3.4"/><circle cx="2.5" cy="3.4" r="3.4"/>
                    <circle cx="-2.5" cy="3.4" r="3.4"/><circle cx="-4" cy="-1.3" r="3.4"/>
                </g>
                <circle r="1.8" style="fill:var(--gold)"/>
            </g>
        </symbol>
    </defs>
</svg>

{{-- ================= SAMPUL ================= --}}
<section class="cover" id="cover" aria-label="Sampul undangan">
    <svg class="orn orn-tl" aria-hidden="true"><use href="#sprig"/></svg>
    <svg class="orn orn-tr" aria-hidden="true"><use href="#sprig"/></svg>
    <svg class="orn orn-bl" aria-hidden="true"><use href="#sprig"/></svg>
    <svg class="orn orn-br" aria-hidden="true"><use href="#sprig"/></svg>

    <div class="cover-inner">
        <p class="kicker">The Wedding of</p>
        <h1 class="script cover-names">{{ $couple[0]['nick'] }}<span>&amp;</span>{{ $couple[1]['nick'] }}</h1>
        <p class="cover-date">{{ $first['date_label'] }}</p>

        <div class="cover-guest">
            <small>Kepada Yth. Bapak/Ibu/Saudara/i</small>
            <strong>{{ $guest }}</strong>
            <small>di tempat</small>
        </div>

        <button type="button" class="btn" id="openBtn">Buka Undangan</button>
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

<div class="page" id="page">

    {{-- ================= HERO ================= --}}
    <section class="hero" id="home">
        <svg class="orn orn-tl" aria-hidden="true"><use href="#sprig"/></svg>
        <svg class="orn orn-tr" aria-hidden="true"><use href="#sprig"/></svg>

        <div class="hero-inner reveal">
            <p class="kicker">Kami akan menikah</p>
            <h2 class="script hero-names">{{ $couple[0]['nick'] }}<span>&amp;</span>{{ $couple[1]['nick'] }}</h2>
            <svg class="divider" aria-hidden="true"><use href="#divider"/></svg>
            <p class="hero-date">{{ $first['date_label'] }}</p>
            <p class="hero-place">{{ $first['place'] }}</p>
        </div>

        <div class="opening reveal">
            <p>{{ $inv['opening'] }}</p>
            @if (! empty($inv['verse']))
                <blockquote>
                    &ldquo;{{ $inv['verse']['text'] }}&rdquo;
                    @if (! empty($inv['verse']['source']))
                        <cite>{{ $inv['verse']['source'] }}</cite>
                    @endif
                </blockquote>
            @endif
        </div>
    </section>

    {{-- ================= COUNTDOWN ================= --}}
    <section class="section tint" id="countdown">
        <div class="head reveal">
            <p class="kicker">Menghitung hari</p>
            <h2>Menuju Hari Bahagia</h2>
        </div>
        <div class="count reveal" id="count" data-target="{{ $inv['countdown'] }}">
            <div><b data-unit="d">00</b><span>Hari</span></div>
            <div><b data-unit="h">00</b><span>Jam</span></div>
            <div><b data-unit="m">00</b><span>Menit</span></div>
            <div><b data-unit="s">00</b><span>Detik</span></div>
        </div>
        <p class="count-done" id="countDone" hidden>Hari bahagia telah tiba.</p>
    </section>

    {{-- ================= MEMPELAI ================= --}}
    <section class="section" id="mempelai">
        <div class="head reveal">
            <p class="kicker">Mempelai</p>
            <h2>Dua Hati, Satu Tujuan</h2>
        </div>

        @foreach ($couple as $i => $p)
            <article class="person reveal">
                <div class="arch">
                    @if (! empty($p['photo']))
                        <img src="{{ $p['photo'] }}" alt="{{ $p['full_name'] }}" loading="lazy">
                    @else
                        <div class="ph"><span class="script">{{ mb_substr($p['nick'], 0, 1) }}</span></div>
                    @endif
                </div>
                <p class="role">{{ $p['role'] }}</p>
                <h3 class="script name">{{ $p['full_name'] }}</h3>
                <p class="parents">{{ $p['parents'] }}</p>
                @if (! empty($p['instagram']))
                    <a class="ig" href="https://instagram.com/{{ $p['instagram'] }}" rel="noopener" target="_blank">@@{{ $p['instagram'] }}</a>
                @endif
            </article>
            @if ($i === 0)
                <p class="amp script reveal" aria-hidden="true">&amp;</p>
            @endif
        @endforeach
    </section>

    {{-- ================= ACARA ================= --}}
    <section class="section tint" id="acara">
        <svg class="orn orn-tr" aria-hidden="true"><use href="#sprig"/></svg>
        <div class="head reveal">
            <p class="kicker">Save the date</p>
            <h2>Rangkaian Acara</h2>
        </div>

        @foreach ($events as $e)
            <article class="event reveal">
                <h3>{{ $e['name'] }}</h3>
                <p class="event-date">{{ $e['date_label'] }}</p>
                <p class="event-time">{{ $e['time_label'] }}</p>
                <svg class="divider small" aria-hidden="true"><use href="#divider"/></svg>
                <p class="event-place">{{ $e['place'] }}</p>
                <p class="event-addr">{{ $e['address'] }}</p>
                <div class="event-actions">
                    <a class="btn btn-ghost btn-sm" href="{{ $mapsLink($e) }}" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['pin'] !!}</svg>Buka Peta
                    </a>
                    <a class="btn btn-ghost btn-sm" href="{{ $calendarUrl($e) }}" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['cal-add'] !!}</svg>Simpan Tanggal
                    </a>
                </div>
            </article>
        @endforeach

        <div class="map reveal">
            <iframe title="Peta lokasi acara" src="{{ $mapsEmbed($first) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        </div>
    </section>

    {{-- ================= KISAH ================= --}}
    @if (! empty($inv['story']))
    <section class="section" id="kisah">
        <div class="head reveal">
            <p class="kicker">Kisah kami</p>
            <h2>Perjalanan Cinta</h2>
        </div>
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
    <section class="section tint" id="galeri">
        <div class="head reveal">
            <p class="kicker">Galeri</p>
            <h2>Potret Kebersamaan</h2>
        </div>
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

    @if (! empty($inv['gifts']) || ! empty($inv['gift_address']))
    {{-- ================= KADO ================= --}}
    <section class="section" id="kado">
        <div class="head reveal">
            <p class="kicker">Tanda kasih</p>
            <h2>Kado Digital</h2>
            <p class="lead">Kehadiran dan doa Anda adalah hadiah terbaik. Bila ingin memberi tanda kasih, Anda dapat menggunakan salah satu cara berikut.</p>
        </div>

        @foreach ($inv['gifts'] as $g)
            <article class="gift reveal">
                <svg class="gift-ico" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['gift'] !!}</svg>
                <p class="gift-bank">{{ $g['bank'] }}</p>
                <p class="gift-number">{{ $g['number'] }}</p>
                <p class="gift-holder">a.n. {{ $g['holder'] }}</p>
                <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $g['number'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Nomor
                </button>
            </article>
        @endforeach

        @if (! empty($inv['gift_address']))
            <article class="gift reveal">
                <svg class="gift-ico" viewBox="0 0 24 24" aria-hidden="true">{!! $icons['pin'] !!}</svg>
                <p class="gift-bank">Kirim Kado</p>
                <p class="gift-holder">{{ $inv['gift_address'] }}</p>
                <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $inv['gift_address'] }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['copy'] !!}</svg>Salin Alamat
                </button>
            </article>
        @endif
    </section>
    @endif

    {{-- ================= RSVP ================= --}}
    <section class="section tint" id="rsvp">
        <svg class="orn orn-tl" aria-hidden="true"><use href="#sprig"/></svg>
        <div class="head reveal">
            <p class="kicker">RSVP</p>
            <h2>Konfirmasi Kehadiran</h2>
            <p class="lead">Mohon konfirmasi kehadiran sebelum {{ $inv['rsvp_deadline'] }}.</p>
        </div>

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
            <textarea id="rsvpMsg" name="message" rows="4" maxlength="500" placeholder="Tulis ucapan untuk kedua mempelai"></textarea>

            {{-- Kolom jebakan untuk bot: manusia tidak melihatnya, jadi harus tetap kosong --}}
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

            <button class="btn" type="submit">Kirim</button>
            <p class="form-note" id="rsvpNote" role="status" hidden></p>
        </form>

        <div class="wishes" id="wishes">
            <h3 class="reveal">Ucapan dari Tamu</h3>
            @foreach ($inv['wishes'] as $w)
                <article class="wish reveal">
                    <strong>{{ $w['name'] }}</strong>
                    <span>{{ $w['time'] }}</span>
                    <p>{{ $w['message'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ================= PENUTUP ================= --}}
    <section class="closing" id="penutup">
        <svg class="orn orn-tl" aria-hidden="true"><use href="#sprig"/></svg>
        <svg class="orn orn-tr" aria-hidden="true"><use href="#sprig"/></svg>
        <div class="reveal">
            <p class="closing-text">{{ $inv['closing'] }}</p>
            <p class="kicker">Hormat kami</p>
            <p class="script closing-names">{{ $couple[0]['nick'] }} &amp; {{ $couple[1]['nick'] }}</p>
        </div>
    </section>

    <footer class="foot">
        <p>Dibuat dengan <a href="{{ url('/') }}">{{ $inv['brand'] }}</a></p>
    </footer>
</div>

{{-- ================= NAVIGASI BAWAH ================= --}}
<nav class="dock" id="dock" aria-label="Navigasi undangan" hidden>
    <a href="#home" data-spy="home"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['home'] !!}</svg><span>Awal</span></a>
    <a href="#mempelai" data-spy="mempelai"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['heart'] !!}</svg><span>Mempelai</span></a>
    <a href="#acara" data-spy="acara"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['calendar'] !!}</svg><span>Acara</span></a>
    <a href="#kado" data-spy="kado"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['gift'] !!}</svg><span>Kado</span></a>
    <a href="#rsvp" data-spy="rsvp"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['message'] !!}</svg><span>RSVP</span></a>
</nav>

<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>

<div class="lightbox" id="lightbox" hidden>
    <button type="button" class="lightbox-close" aria-label="Tutup">&times;</button>
    <img alt="" src="">
</div>

<script src="{{ asset('templates/invitation.js') }}?v={{ filemtime(public_path('templates/invitation.js')) }}" defer></script>
</body>
</html>