@php
    /* =====================================================================
       PUSAT PENGATURAN
       Ubah semua data khas Kenira di blok ini. Semua nilai di bawah hanya CONTOH.
       Teks, harga, dan kebijakan harus Anda sesuaikan dengan layanan yang benar-benar Anda tawarkan.
       ===================================================================== */
    $cfg = \App\Models\Setting::values();

    $waLink    = fn (string $text) => 'https://wa.me/' . $cfg['wa'] . '?text=' . rawurlencode($text);
    $orderLink = $waLink('Halo ' . $cfg['brand'] . ', saya ingin memesan undangan digital.');

    /* Ikon (gaya garis sederhana, 24x24) */
    $icons = [
        'users'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'    => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'music'   => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'message' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
        'gift'    => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5C11 3 12 8 12 8s1-5 4.5-5a2.5 2.5 0 0 1 0 5"/>',
        'video'   => '<path d="m22 8-6 4 6 4V8Z"/><rect x="2" y="6" width="14" height="12" rx="2"/>',
        'link'    => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'phone'   => '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/>',
        'sheet'   => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h8"/>',
        'check'   => '<path d="M20 6 9 17l-5-5"/>',
        'chat'    => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'pay'     => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
        'image'   => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>',
        'sparkle' => '<path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/>',
    ];

    /* Keunggulan */
    $features = [
        ['users',   'Tamu tanpa batas',        'Undang sebanyak yang Anda mau. Jumlah tamu tidak mempengaruhi harga paket.'],
        ['user',    'Nama tamu personal',      'Setiap tamu punya link sendiri dan disapa dengan namanya saat membuka undangan.'],
        ['link',    'Satu link, mudah dibagikan', 'Bagikan lewat WhatsApp, Instagram, atau pesan apa pun. Tanpa aplikasi tambahan.'],
        ['message', 'Ucapan dan doa',          'Tamu menulis ucapan langsung di undangan. Anda bisa menyembunyikan ucapan yang tidak pantas.'],
        ['music',   'Musik latar pilihan',     'Pilih lagu yang sesuai suasana acara Anda dan putar otomatis saat undangan dibuka.'],
        ['gift',    'Kado digital',            'Cantumkan nomor rekening, e-wallet, atau alamat pengiriman kado dengan rapi.'],
        ['video',   'Siaran langsung',         'Tambahkan link siaran langsung untuk keluarga dan teman yang tidak bisa hadir.'],
        ['phone',   'Nyaman dibuka di HP',     'Tampilan dirancang untuk layar ponsel, karena sebagian besar tamu membukanya dari sana.'],
    ];

    /* Template (pratinjau digambar dengan CSS; ganti dengan tangkapan layar template asli Anda nanti) */
 $templates = \App\Models\Template::with('category')->visibleOrdered()
    ->get()
    ->map(fn ($t) => [$t->name, $t->category?->name ?? 'Umum', $t->demo_slug])
    ->all();

    /* Langkah pesan */
    $steps = [
        ['chat',  'Pilih dan konsultasi', 'Pilih template, lalu chat kami lewat WhatsApp untuk menentukan paket dan kebutuhan.'],
        ['pay',   'Bayar',                'Lakukan pembayaran sesuai arahan admin. Slot pengerjaan Anda kami amankan.'],
        ['image', 'Kirim data dan foto',  'Isi formulir berisi nama, acara, lokasi, serta foto yang ingin ditampilkan.'],
        ['link',  'Terima undangan',      'Kami kerjakan dalam ' . $cfg['duration'] . '. Anda menerima link undangan dan link pengelola tamu.'],
    ];

    /* Paket (harga hanya contoh) */
    $packages = [
        [
            'name' => 'Basic', 'price' => 'Rp 59.000', 'tag' => 'Sederhana dan cukup', 'hot' => false,
            'items' => ['1 template pilihan', 'Tamu tanpa batas', 'Nama tamu personal', 'Ucapan dan doa', 'Musik latar', 'Galeri hingga 8 foto', 'Kelola tamu lewat Excel', 'Masa aktif ' . $cfg['active']],
        ],
        [
            'name' => 'Premium', 'price' => 'Rp 99.000', 'tag' => 'Paling banyak dipilih', 'hot' => true,
            'items' => ['Semua fitur Basic', 'Galeri hingga 15 foto', 'Kado digital', 'Link siaran langsung', 'Peta lokasi acara', 'Masa aktif 6 bulan'],
        ],
        [
            'name' => 'Eksklusif', 'price' => 'Rp 149.000', 'tag' => 'Paling lengkap', 'hot' => false,
            'items' => ['Semua fitur Premium', 'Ganti palet warna', '1x revisi besar', 'Pengerjaan prioritas 24 jam', 'Masa aktif 12 bulan'],
        ],
    ];

    /* Add-on (harga hanya contoh) */
    $addons = [
        ['Pengerjaan kilat 24 jam', 'Rp 35.000'],
        ['Ganti palet warna',       'Rp 20.000'],
        ['Tambah 6 foto',           'Rp 12.000'],
        ['Link kedua (dua keluarga)', 'Rp 40.000'],
        ['Perpanjang masa aktif 3 bulan', 'Rp 15.000'],
        ['Revisi besar',            'Rp 30.000'],
    ];

    /* FAQ (jawaban hanya contoh, samakan dengan kebijakan Anda) */
    $faqs = [
        ['Berapa lama undangan aktif?', 'Masa aktif standar ' . $cfg['active'] . ' dihitung dari hari acara. Anda bisa memperpanjangnya lewat add-on.'],
        ['Berapa lama pengerjaannya?', 'Estimasi ' . $cfg['duration'] . ' sejak data dan foto lengkap kami terima. Tersedia layanan kilat bila Anda butuh lebih cepat.'],
        ['Apakah jumlah tamu dibatasi?', 'Tidak. Anda bebas menambah tamu sebanyak yang dibutuhkan tanpa biaya tambahan.'],
        ['Bagaimana cara mengirim undangan ke banyak tamu?', 'Isi daftar nama di file Excel, unggah ke halaman pengelola, lalu unduh daftar berisi link personal dan pesan siap kirim untuk setiap tamu.'],
        ['Bagaimana cara pembayarannya?', 'Pembayaran dilakukan setelah Anda memilih paket lewat WhatsApp. Admin akan mengirimkan rincian dan metode yang tersedia.'],
        ['Apakah data undangan bisa direvisi?', 'Revisi kecil seperti salah ketik atau pergantian foto dapat kami bantu sesuai ketentuan paket. Perubahan besar dihitung sebagai revisi besar.'],
        ['Bagaimana dengan ucapan yang tidak pantas?', 'Anda dapat menyembunyikan ucapan dari halaman pengelola kapan saja.'],
        ['Apakah data tamu saya aman?', 'Daftar tamu hanya bisa dibuka lewat link pengelola rahasia milik Anda dan tidak ditampilkan di halaman publik.'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cfg['brand'] }} - Undangan Pernikahan Digital</title>
    <meta name="description" content="Undangan pernikahan digital yang cantik. Tamu tanpa batas, nama tamu personal, ucapan dan doa, dibagikan lewat satu link. Pesan mudah lewat WhatsApp.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $cfg['brand'] }} - Undangan Pernikahan Digital">
    <meta property="og:description" content="Undangan digital yang cantik, tamu tanpa batas, dibagikan lewat satu link.">
    <meta name="theme-color" content="#2f5d50">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%232f5d50'/%3E%3Ctext x='16' y='22' font-size='18' text-anchor='middle' fill='%23faf7f2' font-family='Georgia,serif'%3EK%3C/text%3E%3C/svg%3E">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v=2">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>

<a class="skip" href="#konten">Lompat ke konten</a>

<header class="nav" id="top">
    <div class="container nav-inner">
        <a href="#top" class="brand">{{ $cfg['brand'] }}</a>
        <nav class="menu" id="menu" aria-label="Navigasi utama">
            <a href="#fitur">Fitur</a>
            <a href="#template">Template</a>
            <a href="#kelola">Kelola Tamu</a>
            <a href="#harga">Harga</a>
            <a href="#cara">Cara Pesan</a>
            <a href="#faq">FAQ</a>
            <a class="btn btn-small menu-cta" href="{{ $orderLink }}">Pesan Sekarang</a>
        </nav>
        <button class="nav-toggle" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main id="konten">

    {{-- ============ HERO ============ --}}
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-text">
                <p class="eyebrow">Undangan pernikahan digital</p>
                <h1>Undangan yang cantik, dibagikan dengan <em>satu link</em></h1>
                <p class="lead">Tamu tanpa batas, nama tamu personal, ucapan dan doa langsung di undangan. Pesan lewat WhatsApp, kami yang mengerjakan.</p>
                <div class="hero-actions">
                    <a class="btn" href="{{ $orderLink }}">Pesan lewat WhatsApp</a>
                    <a class="btn btn-ghost" href="#template">Coba buat gratis</a>
                </div>
                <ul class="hero-points">
                    <li><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>Mulai dari {{ $cfg['price_from'] }}</li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>Selesai {{ $cfg['duration'] }}</li>
                    <li><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>Aktif {{ $cfg['active'] }}</li>
                </ul>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="phone">
                    <div class="phone-notch"></div>
                    <div class="phone-screen">
                        <div class="inv-small">The Wedding of</div>
                        <div class="inv-names">Raka<span>&amp;</span>Sekar</div>
                        <div class="inv-date">Sabtu, 12 Desember 2026</div>
                        <div class="inv-guest">
                            <small>Kepada Yth.</small>
                            <strong>Pak Andi &amp; Keluarga</strong>
                        </div>
                        <div class="inv-btn">Buka Undangan</div>
                    </div>
                </div>
                <div class="float-chip chip-a"><svg viewBox="0 0 24 24">{!! $icons['message'] !!}</svg>Ucapan dan doa</div>
                <div class="float-chip chip-b"><svg viewBox="0 0 24 24">{!! $icons['music'] !!}</svg>Musik latar</div>
            </div>
        </div>
    </section>

    {{-- ============ FITUR ============ --}}
    <section class="section" id="fitur">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Fitur</p>
                <h2>Semua yang dibutuhkan undangan Anda</h2>
                <p>Lengkap tanpa membuatnya rumit, baik untuk Anda maupun untuk tamu.</p>
            </div>
            <div class="grid grid-4">
                @foreach ($features as $f)
                    <article class="card reveal">
                        <span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$f[0]] !!}</svg></span>
                        <h3>{{ $f[1] }}</h3>
                        <p>{{ $f[2] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ TEMPLATE ============ --}}
    <section class="section section-tint" id="template">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Template</p>
                <h2>Pilih tampilan yang paling mewakili Anda</h2>
                <p>Semua template nyaman dibuka di HP. Tidak menemukan yang cocok? Ceritakan seleranya lewat WhatsApp.</p>
            </div>
            <div class="grid grid-3">
                @foreach ($templates as $t)
    <article class="tpl reveal">
        <div class="tpl-preview tpl-live">
            @if (! empty($t[2]))
                <iframe src="{{ url('/demo/' . $t[2]) }}" title="Pratinjau {{ $t[0] }}" loading="lazy" tabindex="-1" aria-hidden="true"></iframe>
            @else
                <span class="tpl-empty">Desain belum tersedia</span>
            @endif
        </div>
        <div class="tpl-info">
            <div>
                <h3>{{ $t[0] }}</h3>
                <span class="pill">{{ $t[1] }}</span>
            </div>
            <span>
                @if (! empty($t[2]))
                    <a class="link" href="{{ url('/demo/' . $t[2]) }}" target="_blank" rel="noopener">Lihat demo</a> &middot;
                    <a class="btn btn-small" href="{{ url('/coba/' . $t[2]) }}" data-coba="{{ $t[2] }}">Buat</a>
                @else
                    <a class="link" href="{{ $waLink('Halo ' . $cfg['brand'] . ', saya tertarik dengan template ' . $t[0] . '.') }}">Pilih template</a>
                @endif
            </span>
        </div>
    </article>
@endforeach
            </div>
        </div>
    </section>

    {{-- ============ KELOLA TAMU (keunggulan khas) ============ --}}
    <section class="section" id="kelola">
        <div class="container kelola">
            <div class="kelola-text reveal">
                <p class="eyebrow">Kelola tamu</p>
                <h2>Daftar tamu cukup lewat Excel</h2>
                <p>Tidak perlu memasukkan nama satu per satu. Isi di Excel yang sudah Anda kenal, unggah, lalu bagikan.</p>
                <ol class="mini-steps">
                    <li><span><b>Unduh template</b> Excel dari halaman pengelola.</span></li>
                    <li><span><b>Isi nama tamu</b> (dan nomor WhatsApp bila ada).</span></li>
                    <li><span><b>Unggah kembali.</b> Link personal tiap tamu dibuat otomatis.</span></li>
                    <li><span><b>Unduh hasilnya</b> berisi link dan pesan siap kirim, lalu tinggal bagikan.</span></li>
                </ol>
            </div>
            <div class="sheet reveal" aria-hidden="true">
                <div class="sheet-bar"><svg viewBox="0 0 24 24">{!! $icons['sheet'] !!}</svg>daftar-tamu.xlsx</div>
                <table>
                    <thead>
                        <tr><th>Nama</th><th>Nomor WA</th><th>Link Undangan</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Pak Andi &amp; Keluarga</td><td>6281234567801</td><td>{{ $cfg['domain'] }}/raka-sekar?to=pak-andi</td></tr>
                        <tr><td>Bu Ratna</td><td>6281234567802</td><td>{{ $cfg['domain'] }}/raka-sekar?to=bu-ratna</td></tr>
                        <tr><td>Kak Dimas</td><td>6281234567803</td><td>{{ $cfg['domain'] }}/raka-sekar?to=kak-dimas</td></tr>
                        <tr><td>Tim Kantor</td><td>6281234567804</td><td>{{ $cfg['domain'] }}/raka-sekar?to=tim-kantor</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ============ CARA PESAN ============ --}}
    <section class="section section-tint" id="cara">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Cara pesan</p>
                <h2>Empat langkah, tanpa ribet</h2>
                <p>Semua dilakukan lewat WhatsApp. Anda tidak perlu menguasai desain atau pemrograman.</p>
            </div>
            <ol class="steps">
                @foreach ($steps as $i => $s)
                    <li class="step reveal">
                        <span class="step-no">{{ $i + 1 }}</span>
                        <span class="ico"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons[$s[0]] !!}</svg></span>
                        <h3>{{ $s[1] }}</h3>
                        <p>{{ $s[2] }}</p>
                    </li>
                @endforeach
            </ol>
            <p class="center reveal"><a class="btn" href="{{ $orderLink }}">Mulai pesan sekarang</a></p>
        </div>
    </section>

    {{-- ============ HARGA ============ --}}
    <section class="section" id="harga">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow">Harga</p>
                <h2>Pilih paket yang sesuai</h2>
                <p>Harga transparan. Butuh tambahan? Pilih add-on sesuai kebutuhan.</p>
            </div>
            <div class="grid grid-3 pricing">
                @foreach ($packages as $p)
                    <article class="price-card reveal {{ $p['hot'] ? 'hot' : '' }}">
                        @if ($p['hot'])
                            <span class="badge">{{ $p['tag'] }}</span>
                        @endif
                        <h3>{{ $p['name'] }}</h3>
                        @if (! $p['hot'])
                            <p class="tag">{{ $p['tag'] }}</p>
                        @endif
                        <p class="price">{{ $p['price'] }}</p>
                        <ul>
                            @foreach ($p['items'] as $item)
                                <li><svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['check'] !!}</svg>{{ $item }}</li>
                            @endforeach
                        </ul>
                        <a class="btn {{ $p['hot'] ? '' : 'btn-ghost' }}" href="{{ $waLink('Halo ' . $cfg['brand'] . ', saya tertarik dengan paket ' . $p['name'] . '.') }}">Pilih {{ $p['name'] }}</a>
                    </article>
                @endforeach
            </div>

            <div class="addons reveal">
                <h3>Add-on</h3>
                <ul>
                    @foreach ($addons as $a)
                        <li><span>{{ $a[0] }}</span><b>{{ $a[1] }}</b></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section class="section section-tint" id="faq">
        <div class="container narrow">
            <div class="section-head reveal">
                <p class="eyebrow">FAQ</p>
                <h2>Pertanyaan yang sering diajukan</h2>
            </div>
            <div class="faq reveal">
                @foreach ($faqs as $q)
                    <details>
                        <summary>{{ $q[0] }}</summary>
                        <p>{{ $q[1] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CTA AKHIR ============ --}}
    <section class="cta">
        <div class="container center reveal">
            <h2>Siap membuat undangan Anda?</h2>
            <p>Ceritakan acara Anda lewat WhatsApp. Kami bantu dari pemilihan template sampai undangan siap dibagikan.</p>
            <a class="btn btn-light" href="{{ $orderLink }}">Chat via WhatsApp</a>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-inner">
        <div>
            <a href="#top" class="brand brand-light">{{ $cfg['brand'] }}</a>
            <p>Undangan pernikahan digital yang rapi dan mudah dibagikan.</p>
        </div>
        <nav aria-label="Tautan footer">
            <a href="#fitur">Fitur</a>
            <a href="#template">Template</a>
            <a href="#harga">Harga</a>
            <a href="#faq">FAQ</a>
        </nav>
        <div class="contact">
            <a href="{{ $orderLink }}">WhatsApp</a>
            @if ($cfg['instagram'] !== '')
                <a href="https://instagram.com/{{ $cfg['instagram'] }}" rel="noopener">Instagram</a>
            @endif
        </div>
    </div>
    <div class="container copy">&copy; <span id="year">2026</span> {{ $cfg['brand'] }}. Hak cipta dilindungi.</div>
</footer>

<a class="wa-float" href="{{ $orderLink }}" aria-label="Chat lewat WhatsApp">
    <svg viewBox="0 0 24 24" aria-hidden="true">{!! $icons['chat'] !!}</svg><span>Chat</span>
</a>

@include('partials.coba-overlay')

<script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>