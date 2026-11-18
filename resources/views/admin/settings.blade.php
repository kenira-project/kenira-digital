@extends('admin.layout')

@section('title', 'Pengaturan Umum')

@section('content')
    <h1>Pengaturan Umum</h1>
    <p class="muted">Data ini tampil di seluruh landing page, seperti nomor WhatsApp dan harga.</p>

    @if ($errors->any())
        <div class="alert alert-error">Ada isian yang belum benar. Periksa pesan di bawah kolomnya.</div>
    @endif

    <form class="form" method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        @foreach ($fields as $key => $meta)
            <div class="field">
                <label for="{{ $key }}">{{ $meta['label'] }}</label>
                <input id="{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $values[$key]) }}">
                <small>{{ $meta['hint'] }}</small>
                @error($key)
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        @endforeach

        <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn-link" href="{{ url('/') }}" target="_blank" rel="noopener">Lihat landing page</a>
        </div>
    </form>
@endsection