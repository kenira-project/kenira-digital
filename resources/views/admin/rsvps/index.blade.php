@extends('admin.layout')

@section('title', 'RSVP')

@section('content')
    <h1>RSVP: {{ $invitation->names_short }}</h1>
    <p class="muted"><a class="link" href="{{ route('admin.invitations') }}">&larr; Kembali ke daftar undangan</a></p>

    @if (session('status'))
        <div class="alert alert-ok" style="margin-top:16px">{{ session('status') }}</div>
    @endif

    <p style="margin:18px 0">
        <span class="pill">Hadir: {{ $hadir }} konfirmasi ({{ $orang }} orang)</span>
        <span class="pill">Tidak hadir: {{ $tidak }}</span>
        <span class="pill">Total tanggapan: {{ $rows->count() }}</span>
    </p>

    <div class="list">
        @forelse ($rows as $r)
            <div class="item">
                <div class="item-main">
                    <strong>{{ $r->name }}</strong>
                    <span class="muted"> &middot; {{ $r->created_at->format('d/m/Y H:i') }}</span>
                    @if ($r->message)
                        <br><span>{{ $r->message }}</span>
                    @endif
                </div>
                <span class="pill">{{ $r->attendance === 'hadir' ? 'Hadir · ' . $r->guests . ' orang' : 'Tidak hadir' }}</span>
                <div class="row-actions">
                    <form method="POST" action="{{ route('admin.rsvps.toggle', $r) }}">
                        @csrf @method('PATCH')
                        <button class="btn-sm" type="submit">{{ $r->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.rsvps.destroy', $r) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn-sm btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="muted">Belum ada tanggapan.</p>
        @endforelse
    </div>
@endsection