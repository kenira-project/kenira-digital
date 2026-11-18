<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') - Admin Kenira</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <a class="logo" href="{{ route('admin.dashboard') }}">Kenira <small>Admin</small></a>

        <nav>
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Ringkasan</a>
            <a class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">Pengaturan Umum</a>
            <a class="{{ request()->routeIs('admin.invitations*') ? 'active' : '' }}" href="{{ route('admin.invitations') }}">Undangan</a>
            <a class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories') }}">Kategori</a>
            <a class="{{ request()->routeIs('admin.templates*') ? 'active' : '' }}" href="{{ route('admin.templates') }}">Template</a>
            <span class="soon">Paket dan Add-on</span>
            <span class="soon">FAQ dan Fitur</span>
            <a href="{{ url('/') }}" target="_blank" rel="noopener">Lihat landing page</a>
        </nav>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="logout">Keluar</button>
        </form>
    </aside>

    <main class="content">
        @if (session('status'))
            <div class="alert alert-ok">{{ session('status') }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>