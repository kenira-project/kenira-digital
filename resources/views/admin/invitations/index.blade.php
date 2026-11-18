@extends('admin.layout')

@section('title', 'Undangan')

@section('content')
    <h1>Undangan</h1>
    <p class="muted">Satu undangan = satu pembeli. Buat setelah pembeli mengirim datanya.</p>

    @if (session('status'))
        <div class="alert alert-ok" style="margin-top:16px">{{ session('status') }}</div>
    @endif

    <p style="margin:20px 0"><a class="btn" href="{{ route('admin.invitations.create') }}">Undangan baru</a></p>

    <div class="list">
        @forelse ($invitations as $i)
            <div class="item">
                <div class="item-main">
                    <strong>{{ $i->names_short }}</strong><br>
                    <span class="muted">/u/{{ $i->code }}</span>
                </div>
                <span class="pill">{{ $i->template?->name ?? 'Tanpa template' }}</span>
                <div class="row-actions">
                    <a class="btn-sm" href="{{ url('/u/' . $i->code) }}" target="_blank" rel="noopener">Buka</a>
                    <button type="button" class="btn-sm" data-u="{{ url('/kelola/' . $i->manage_token) }}" onclick="navigator.clipboard.writeText(this.dataset.u); this.textContent='Tersalin'">Salin tautan kelola</button>
                    <a class="btn-sm" href="{{ route('admin.rsvps', $i) }}">RSVP ({{ $i->rsvps_count }})</a>
                    <a class="btn-sm" href="{{ route('admin.invitations.edit', $i) }}">Ubah</a>
                    <form method="POST" action="{{ route('admin.invitations.destroy', $i) }}" onsubmit="return confirm('Hapus undangan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn-sm btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="muted">Belum ada undangan.</p>
        @endforelse
    </div>
@endsection