@extends('admin.layout')

@section('title', 'Ringkasan')

@section('content')
    <h1>Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="muted">Dari sini Anda akan mengatur isi landing page.</p>

    <div class="cards">
        <div class="card"><h3>Pengaturan Umum</h3><p>Nomor WhatsApp, harga mulai dari, estimasi pengerjaan.</p><span class="tag">Segera</span></div>
        <div class="card"><h3>Template</h3><p>Nama, kategori, dan warna template.</p><span class="tag">Segera</span></div>
        <div class="card"><h3>Paket dan Add-on</h3><p>Harga dan daftar fitur tiap paket.</p><span class="tag">Segera</span></div>
        <div class="card"><h3>FAQ dan Fitur</h3><p>Pertanyaan umum dan keunggulan layanan.</p><span class="tag">Segera</span></div>
    </div>
@endsection