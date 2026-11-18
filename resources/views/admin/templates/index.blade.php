@extends('admin.layout')

@section('title', 'Template')

@section('content')
    <div class="page-head">
        <div>
            <h1>Template</h1>
            <p class="muted">Urutan di sini sama dengan urutan di landing page.</p>
        </div>
        <a class="btn" href="{{ route('admin.templates.create') }}">Tambah template</a>
    </div>

    @if ($templates->isEmpty())
        <div class="card empty">Belum ada template.</div>
    @else
        <div class="list">
            @foreach ($templates as $t)
                <div class="item {{ $t->is_visible ? '' : 'is-off' }}">
                    <div class="swatch" style="--a: {{ $t->color_a }}; --b: {{ $t->color_b }};"></div>

                    <div class="item-main">
                        <strong>{{ $t->name }}</strong>
                        <span class="pill">{{ $t->category?->name ?? 'Tanpa kategori' }}</span>
                        @unless ($t->is_visible)
                            <span class="pill pill-off">Disembunyikan</span>
                        @endunless
                    </div>

                    <div class="row-actions">
                        <form method="POST" action="{{ route('admin.templates.move', ['template' => $t, 'arah' => 'naik']) }}">
                            @csrf @method('PATCH')
                            <button class="btn-sm" type="submit" aria-label="Naikkan" @disabled($loop->first)>&uarr;</button>
                        </form>
                        <form method="POST" action="{{ route('admin.templates.move', ['template' => $t, 'arah' => 'turun']) }}">
                            @csrf @method('PATCH')
                            <button class="btn-sm" type="submit" aria-label="Turunkan" @disabled($loop->last)>&darr;</button>
                        </form>
                        <form method="POST" action="{{ route('admin.templates.toggle', $t) }}">
                            @csrf @method('PATCH')
                            <button class="btn-sm" type="submit">{{ $t->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                        </form>
                        <a class="btn-sm" href="{{ route('admin.templates.edit', $t) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.templates.destroy', $t) }}" onsubmit="return confirm('Hapus template ini?')">
                            @csrf @method('DELETE')
                            <button class="btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection