@extends('admin.layout')

@section('title', 'Kategori')

@section('content')
    <h1>Kategori</h1>
    <p class="muted">Kelompok template. Nanti tampil sebagai tab di landing page.</p>

    @if ($errors->any())
        <div class="alert alert-error" style="margin-top:16px">{{ $errors->first() }}</div>
    @endif

    <form class="add-box" method="POST" action="{{ route('admin.categories.store') }}">
        @csrf
        <label for="newName">Tambah kategori</label>
        <div class="inline">
            <input id="newName" type="text" name="name" maxlength="60" placeholder="Contoh: Khitanan" required>
            <button class="btn" type="submit">Tambah</button>
        </div>
    </form>

    <div class="list">
        @foreach ($categories as $c)
            <div class="item">
                <form class="item-main inline" method="POST" action="{{ route('admin.categories.update', $c) }}">
                    @csrf @method('PUT')
                    <input type="text" name="name" value="{{ $c->name }}" maxlength="60" required aria-label="Nama kategori">
                    <button class="btn-sm" type="submit">Simpan</button>
                </form>

                <span class="pill">{{ $c->templates_count }} template</span>

                <div class="row-actions">
                    <form method="POST" action="{{ route('admin.categories.move', ['category' => $c, 'arah' => 'naik']) }}">
                        @csrf @method('PATCH')
                        <button class="btn-sm" type="submit" aria-label="Naikkan" @disabled($loop->first)>&uarr;</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.move', ['category' => $c, 'arah' => 'turun']) }}">
                        @csrf @method('PATCH')
                        <button class="btn-sm" type="submit" aria-label="Turunkan" @disabled($loop->last)>&darr;</button>
                    </form>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="btn-sm btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endsection