@php
    /*
     * Template KL Lovely — adaptasi desain berdasarkan screenshot referensi.
     * Kontrak data mengikuti template Cempaka:
     * $inv = data undangan, $guest = nama tamu.
     */
    $couple = $inv['couple'];
    $events = $inv['events'];
    $first = $events[0];

    $coverPhoto = null;
    foreach (($inv['gallery'] ?? []) as $g) {
        if (!empty($g['src'])) { $coverPhoto = $g['src']; break; }
    }
    if (!$coverPhoto) {
        foreach ($couple as $p) {
            if (!empty($p['photo'])) { $coverPhoto = $p['photo']; break; }
        }
    }

    $introDate = date('d F Y', strtotime($first['start']));
    $calendarUrl = fn (array $e) => 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . rawurlencode($e['name'] . ' ' . $inv['names_short'])
        . '&dates=' . date('Ymd\THis', strtotime($e['start'])) . '/' . date('Ymd\THis', strtotime($e['end']))
        . '&ctz=Asia/Jakarta'
        . '&location=' . rawurlencode($e['place'] . ', ' . $e['address']);
    $mapsLink = fn (array $e) => 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($e['maps_query']);
    $mapsEmbed = fn (array $e) => 'https://www.google.com/maps?q=' . rawurlencode($e['maps_query']) . '&output=embed';
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#3c4439">
    <title>The Wedding of {{ $inv['names_short'] }}</title>
    <meta property="og:title" content="The Wedding of {{ $inv['names_short'] }}">
    <meta property="og:description" content="Kami mengundang Anda di hari bahagia kami.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('templates/kl-lovely/kl-lovely.css') }}">
</head>
<body class="is-locked">
@if (!empty($inv['music_yt']))
    <div class="yt-wrap" id="yt" data-id="{{ $inv['music_yt']['id'] }}" data-start="{{ (int) ($inv['music_yt']['start'] ?? 0) }}"><div id="ytPlayer"></div></div>
@elseif (!empty($inv['music']))
    <audio id="bgm" src="{{ $inv['music'] }}" loop preload="none"></audio>
@endif

{{-- COVER --}}
<section class="cover" id="cover">
    <div class="cover-bg" @if($coverPhoto) style="background-image:url('{{ $coverPhoto }}')" @endif></div>
    <div class="cover-vignette"></div>
    <div class="cover-content">
        <div class="envelope-scene" aria-hidden="true">
            <div class="envelope">
                <div class="envelope-flap"></div>
                <div class="envelope-front"></div>
                <div class="wax-seal">✿</div>
            </div>
            <div class="heart-paper">
                <div class="heart-paper-inner">
                    <p class="cover-couple">{{ $couple[0]['nick'] }} <span>&amp;</span> {{ $couple[1]['nick'] }}</p>
                    <p class="cover-date">{{ strtoupper(date('d F Y', strtotime($first['start']))) }}</p>
                </div>
            </div>
            <span class="flower flower-left">✿</span>
            <span class="flower flower-right">✾</span>
        </div>
        <div class="cover-invite">
            <p>Dear :</p>
            <strong>{{ $guest ?: 'Tamu Undangan' }}</strong>
            <button type="button" class="open-btn" id="openInvitation">OPEN INVITATION</button>
        </div>
    </div>
</section>

{{-- NAVIGATION --}}
<nav class="nav" id="mainNav">
    <a href="#home">HOME</a>
    <a href="#acara">VENUE</a>
    <a href="#kado">GIFT</a>
    <a href="#rsvp">RSVP</a>
</nav>

<main class="page" id="page">
    {{-- HERO --}}
    <section class="hero" id="home" @if($coverPhoto) style="--hero-image:url('{{ $coverPhoto }}')" @endif>
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow">THE WEDDING OF</p>
            <h1>{{ $couple[0]['nick'] }} <span>&amp;</span> {{ $couple[1]['nick'] }}</h1>
            <div class="hero-meta">
                <span>{{ strtoupper(date('F d, Y', strtotime($first['start']))) }}</span>
                <span>{{ strtoupper($first['address']) }}</span>
            </div>
        </div>
    </section>

    {{-- OPENING / VERSE --}}
    <section class="quote" id="pembuka">
        <p class="arabic">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</p>
        @if(!empty($inv['verse']))
            <blockquote>“{{ $inv['verse']['text'] }}”</blockquote>
            @if(!empty($inv['verse']['source']))<cite>{{ $inv['verse']['source'] }}</cite>@endif
        @else
            <p class="opening-text">{{ $inv['opening'] }}</p>
        @endif
        <span class="calla calla-one">✿</span>
    </section>

    {{-- COUNTDOWN --}}
    <section class="countdown-section">
        <h2>Our forever begins in</h2>
        <div class="countdown" id="countdown" data-target="{{ $inv['countdown'] }}">
            <div><b data-unit="d">00</b><span>DAYS</span></div>
            <div><b data-unit="h">00</b><span>HOURS</span></div>
            <div><b data-unit="m">00</b><span>MINS</span></div>
            <div><b data-unit="s">00</b><span>SECS</span></div>
        </div>
        <p id="countdownDone" hidden>Hari bahagia telah tiba.</p>
    </section>

    {{-- BRIDE & GROOM --}}
    <section class="couple-section" id="mempelai">
        <p class="eyebrow dark">THE HAPPY COUPLE</p>
        <h2 class="section-script">Bride &amp; Groom</h2>
        <p class="section-lead">Dengan penuh rasa syukur, kami memperkenalkan kedua mempelai.</p>
        <div class="couple-grid">
            @foreach($couple as $i => $p)
                <article class="person">
                    <div class="person-photo">
                        @if(!empty($p['photo']))
                            <img src="{{ $p['photo'] }}" alt="{{ $p['full_name'] }}" loading="lazy">
                        @else
                            <span>{{ mb_strtoupper(mb_substr($p['nick'], 0, 1)) }}</span>
                        @endif
                    </div>
                    <h3>{{ $p['nick'] }}</h3>
                    <p class="full-name">{{ $p['full_name'] }}</p>
                    <p class="parents">{{ $p['parents'] }}</p>
                    @if(!empty($p['instagram']))
                        <a class="social-link" href="https://instagram.com/{{ $p['instagram'] }}" target="_blank" rel="noopener">Instagram</a>
                    @endif
                </article>
                @if($i === 0)<div class="couple-and">&amp;</div>@endif
            @endforeach
        </div>
    </section>

    {{-- WEDDING DAY --}}
    <section class="event-section" id="acara">
        <p class="eyebrow">SAVE THE DATE</p>
        <h2 class="section-script light">Wedding Day</h2>
        @foreach($events as $ei => $e)
            <article class="event-card">
                <h3>{{ $e['name'] }}</h3>
                <p class="event-date">{{ $e['date_label'] }}</p>
                <p>{{ $e['time_label'] }}</p>
                <strong>{{ $e['place'] }}</strong>
                <p>{{ $e['address'] }}</p>
                <a class="outline-btn" href="{{ $mapsLink($e) }}" target="_blank" rel="noopener">VIEW LOCATION</a>
                @if($ei < count($events)-1)<hr>@endif
            </article>
        @endforeach
        <a class="calendar-link" href="{{ $calendarUrl($first) }}" target="_blank" rel="noopener">ADD TO CALENDAR</a>
        <div class="map-frame"><iframe title="Peta lokasi acara" src="{{ $mapsEmbed($first) }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
    </section>

    {{-- LOVE STORY --}}
    @if(!empty($inv['story']))
    <section class="story-section" id="kisah">
        <p class="eyebrow dark">A JOURNEY OF LOVE</p>
        <h2 class="section-script">Our Love Story</h2>
        <div class="story-list">
            @foreach($inv['story'] as $s)
                <article><span>{{ $s['when'] }}</span><h3>{{ $s['title'] }}</h3><p>{{ $s['text'] }}</p></article>
            @endforeach
        </div>
    </section>
    @endif

    {{-- GALLERY --}}
    <section class="gallery-section" id="galeri">
        <p class="eyebrow dark">OUR MEMORIES</p>
        <h2 class="section-script">Portrait of Us</h2>
        <div class="gallery-grid">
            @foreach($inv['gallery'] as $g)
                @if(!empty($g['src']))
                    <figure data-full="{{ $g['src'] }}" tabindex="0" role="button" aria-label="Perbesar {{ $g['alt'] }}">
                        <img src="{{ $g['src'] }}" alt="{{ $g['alt'] }}" loading="lazy">
                    </figure>
                @endif
            @endforeach
        </div>
    </section>

    {{-- GIFT --}}
    @if(!empty($inv['gifts']) || !empty($inv['gift_address']))
    <section class="gift-section" id="kado">
        <p class="eyebrow dark">A TOKEN OF LOVE</p>
        <h2 class="section-script">Wedding Gift</h2>
        <p class="section-lead">Doa restu Anda merupakan hadiah terindah bagi kami. Namun jika ingin berbagi tanda kasih, silakan gunakan informasi berikut.</p>
        @foreach($inv['gifts'] as $g)
            <article class="gift-card">
                <p>{{ $g['bank'] }}</p><strong>{{ $g['number'] }}</strong><span>{{ $g['holder'] }}</span>
                <button type="button" class="outline-btn dark-btn" data-copy="{{ $g['number'] }}">SALIN NOMOR</button>
            </article>
        @endforeach
        @if(!empty($inv['gift_address']))
            <article class="gift-card"><p>KIRIM KADO</p><strong>{{ $inv['gift_address'] }}</strong><button type="button" class="outline-btn dark-btn" data-copy="{{ $inv['gift_address'] }}">SALIN ALAMAT</button></article>
        @endif
    </section>
    @endif

    {{-- RSVP & WISHES --}}
    <section class="rsvp-section" id="rsvp">
        <p class="eyebrow">KINDLY RSVP</p>
        <h2 class="section-script light">RSVP &amp; Wishes</h2>
        <p class="section-lead light-lead">Mohon konfirmasi kehadiran dan sampaikan doa untuk kedua mempelai.</p>
        <form class="rsvp-form" id="rsvpForm" method="POST" action="{{ $inv['rsvp_url'] ?? '#' }}" @if(empty($inv['rsvp_url'])) data-demo="1" @endif novalidate>
            @if(!empty($inv['rsvp_url'])) @csrf @endif
            <label for="rsvpName">Nama</label>
            <input id="rsvpName" name="name" type="text" maxlength="100" value="{{ $guest }}" required>
            <fieldset><legend>Konfirmasi kehadiran</legend>
                <label><input type="radio" name="attendance" value="hadir" checked> Hadir</label>
                <label><input type="radio" name="attendance" value="tidak"> Tidak hadir</label>
            </fieldset>
            <label for="rsvpGuests">Jumlah tamu</label>
            <select id="rsvpGuests" name="guests"><option value="1">1 orang</option><option value="2">2 orang</option><option value="3">3 orang</option><option value="4">4 orang</option><option value="5">5 orang</option></select>
            <label for="rsvpMsg">Ucapan dan doa</label>
            <textarea id="rsvpMsg" name="message" rows="4" maxlength="500" placeholder="Tulis ucapan untuk kedua mempelai"></textarea>
            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button class="submit-btn" type="submit">KIRIM UCAPAN</button>
            <p id="rsvpNote" class="form-note" role="status" hidden></p>
        </form>
        <div class="wishes">
            <h3>Ucapan dari Tamu</h3>
            @foreach($inv['wishes'] as $w)
                <article><strong>{{ $w['name'] }}</strong><span>{{ $w['time'] }}</span><p>{{ $w['message'] }}</p></article>
            @endforeach
        </div>
    </section>

    {{-- CLOSING --}}
    <section class="closing" id="penutup">
        <p class="eyebrow dark">WITH LOVE</p>
        <h2 class="section-script">{{ $couple[0]['nick'] }} &amp; {{ $couple[1]['nick'] }}</h2>
        <p>{{ $inv['closing'] }}</p>
        <footer>Made with love by <a href="{{ url('/') }}">{{ $inv['brand'] }}</a></footer>
    </section>
</main>

@if(!empty($inv['music']) || !empty($inv['music_yt']))
<button class="music-btn" id="musicBtn" type="button" aria-label="Putar musik">♫</button>
@endif
<div class="toast" id="toast" hidden></div>
<div class="lightbox" id="lightbox" hidden><button type="button" aria-label="Tutup">&times;</button><img src="" alt=""></div>

<script>
(() => {
    const cover = document.getElementById('cover');
    const openBtn = document.getElementById('openInvitation');
    const nav = document.getElementById('mainNav');

    openBtn?.addEventListener('click', () => {
        cover.classList.add('is-open');
        document.body.classList.remove('is-locked');
        setTimeout(() => cover.remove(), 1100);
        nav.classList.add('visible');
        document.getElementById('bgm')?.play().catch(() => {});
        if (window.ytPlayer?.playVideo) window.ytPlayer.playVideo();
    });

    const countdown = document.getElementById('countdown');
    if (countdown) {
        const target = new Date(countdown.dataset.target).getTime();
        const done = document.getElementById('countdownDone');
        const tick = () => {
            let diff = target - Date.now();
            if (!Number.isFinite(target) || diff <= 0) {
                countdown.hidden = true; done.hidden = false; return;
            }
            const vals = {d: Math.floor(diff / 86400000), h: Math.floor(diff % 86400000 / 3600000), m: Math.floor(diff % 3600000 / 60000), s: Math.floor(diff % 60000 / 1000)};
            Object.entries(vals).forEach(([k,v]) => { const el = countdown.querySelector(`[data-unit="${k}"]`); if (el) el.textContent = String(v).padStart(2,'0'); });
        };
        tick(); setInterval(tick, 1000);
    }

    const toast = document.getElementById('toast');
    document.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
        try { await navigator.clipboard.writeText(btn.dataset.copy); toast.textContent = 'Berhasil disalin'; }
        catch { toast.textContent = 'Tidak dapat menyalin otomatis'; }
        toast.hidden = false; setTimeout(() => toast.hidden = true, 2200);
    }));

    const lb = document.getElementById('lightbox');
    document.querySelectorAll('.gallery-grid figure').forEach(fig => {
        const show = () => { lb.querySelector('img').src = fig.dataset.full; lb.hidden = false; };
        fig.addEventListener('click', show);
        fig.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); show(); } });
    });
    lb?.querySelector('button')?.addEventListener('click', () => lb.hidden = true);
    lb?.addEventListener('click', e => { if (e.target === lb) lb.hidden = true; });

    document.getElementById('musicBtn')?.addEventListener('click', async e => {
        const audio = document.getElementById('bgm');
        if (!audio) return;
        if (audio.paused) { await audio.play().catch(() => {}); e.currentTarget.classList.add('playing'); }
        else { audio.pause(); e.currentTarget.classList.remove('playing'); }
    });
})();
</script>
</body>
</html>
