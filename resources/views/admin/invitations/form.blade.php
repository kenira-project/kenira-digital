@extends('admin.layout')

@section('title', $invitation->exists ? 'Ubah undangan' : 'Undangan baru')

@section('content')
<h1>{{ $invitation->exists ? 'Ubah undangan' : 'Undangan baru' }}</h1>

@if ($errors->any())
    <div class="alert alert-error" style="margin-top:16px">
        <ul style="margin:0;padding-left:18px">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="edit-grid">
<div class="edit-form">
<form id="invForm" method="POST" enctype="multipart/form-data"
action="{{ $invitation->exists ? route('admin.invitations.update', $invitation) : route('admin.invitations.store') }}">
    @csrf
    @if ($invitation->exists) @method('PUT') @endif

    @include('admin.invitations._fields', ['builder' => false])

    <p style="margin-top:24px">
        <button class="btn" type="submit">Simpan</button>
        <a class="link" href="{{ route('admin.invitations') }}" style="margin-left:14px">Batal</a>
    </p>
</form>
</div>

@include('admin.invitations._preview', [
    'previewUrl'      => route('admin.invitations.preview', $invitation->exists ? ['invitation' => $invitation->id] : []),
    'previewVideoUrl' => route('admin.invitations.preview_video'),
])
</div>
@endsection