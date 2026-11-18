@php
    $brand = \App\Models\Setting::values()['brand'] ?? 'Kenira';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Coba buat undangan {{ $template->name }} - {{ $brand }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/coba.css') }}?v=1">
</head>
<body class="coba">

<header class="coba-top">
    <a class="coba-brand" href="{{ url('/') }}">{{ $brand }}</a>
    <span class="coba-title">Coba buat undangan &middot; {{ $template->name }}</span>
    <span class="sp"></span>
    <a href="{{ url('/#template') }}">Ganti template</a>
</header>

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
            <form id="invForm" method="POST" enctype="multipart/form-data"
                  action="{{ \Illuminate\Support\Facades\Route::has('coba.store') ? route('coba.store') : '#' }}">
                @csrf

                @include('admin.invitations._fields', ['builder' => true])

                <div class="coba-actions">
                    @if (\Illuminate\Support\Facades\Route::has('coba.store'))
                        <button class="btn" type="submit">Simpan dan lanjut</button>
                        <p class="muted">Setelah menyimpan, Anda diarahkan ke halaman pemesanan. Draf Anda tetap bisa diedit lewat tautan yang diberikan.</p>
                    @else
                        <p class="muted">Tombol simpan akan aktif di langkah berikutnya.</p>
                    @endif
                </div>
            </form>
        </div>

        @include('admin.invitations._preview', [
            'previewUrl'  => route('coba.preview'),
            'previewNote' => 'Ini pratinjau contoh. Isian Anda belum tersimpan sampai menekan tombol simpan.',
        ])
    </div>
</main>

</body>
</html>