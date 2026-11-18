@extends('admin.layout')

@section('title', $template->exists ? 'Ubah Template' : 'Tambah Template')

@section('content')
    @php $isEdit = $template->exists; @endphp

    <h1>{{ $isEdit ? 'Ubah Template' : 'Tambah Template' }}</h1>
    <p class="muted">Pratinjau di bawah ikut berubah saat Anda memilih warna.</p>

    @if ($errors->any())
        <div class="alert alert-error" style="margin-top:16px">Ada isian yang belum benar. Periksa pesan di bawah kolomnya.</div>
    @endif

    <form class="form" method="POST" action="{{ $isEdit ? route('admin.templates.update', $template) : route('admin.templates.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nama template</label>
            <input id="name" type="text" name="name" value="{{ old('name', $template->name) }}" maxlength="60" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" {{ (int) old('category_id', $template->category_id) === $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
    <small>Daftar kategori diatur di menu Kategori.</small>
    @error('category_id') <div class="error">{{ $message }}</div> @enderror
</div>
        </div>
<div class="field">
    <label for="demo_slug">Alamat demo</label>
    <input id="demo_slug" type="text" name="demo_slug" value="{{ old('demo_slug', $template->demo_slug) }}" maxlength="60" placeholder="contoh: melati">
    <small>Sesuai nama file di resources/views/templates. Kosongkan jika desainnya belum ada.</small>
    @error('demo_slug') <div class="error">{{ $message }}</div> @enderror
</div>

        <label class="check">
            <input type="hidden" name="is_visible" value="0">
            <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $template->is_visible ?? true))>
            Tampilkan di landing page
        </label>

        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn-link" href="{{ route('admin.templates') }}">Batal</a>
        </div>
    </form>

    <script>
        (function () {
            var preview = document.getElementById('preview');
            [['color_a', '--a'], ['color_b', '--b'], ['color_ink', '--ink']].forEach(function (m) {
                var input = document.getElementById(m[0]);
                input.addEventListener('input', function () {
                    preview.style.setProperty(m[1], input.value);
                });
            });
        })();
    </script>
@endsection