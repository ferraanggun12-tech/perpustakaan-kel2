@php
    $user = Auth::user();
    $staf = $user->isStaf();
@endphp
<div class="sidebar">
    <h2>{{ match ($user->peran) { 'superadmin' => 'SIBINER Super Admin', 'admin' => 'SIBINER Admin', 'petugas' => 'SIBINER Petugas', default => 'SIBINER' } }}</h2>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    @if ($user->hasRole('superadmin'))
        <a href="{{ route('pengguna.index') }}">Kelola Pengguna</a>
    @endif
    @if ($user->hasRole('superadmin', 'admin'))
        <a href="{{ route('kategori.index') }}">Kategori</a>
    @endif
    <a href="{{ route('buku.index') }}">{{ $staf ? 'Kelola Buku' : 'Daftar Buku' }}</a>
    <a href="{{ route('peminjaman.index') }}">{{ $staf ? 'Peminjaman' : 'Peminjaman Saya' }}</a>
    @if ($user->hasRole('superadmin', 'admin'))
        <a href="{{ route('laporan.index') }}">Laporan</a>
    @endif

    <div class="sidebar-user">
        <div class="sidebar-user-nama">{{ $user->nama }}</div>
        <small>{{ $user->label_peran }}</small>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</div>
