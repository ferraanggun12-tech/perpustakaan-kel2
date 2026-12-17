@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<h1>Kelola Pengguna</h1>

@if (session('success'))
    <div class="alert">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<a href="{{ route('pengguna.create') }}">Tambah Pengguna</a>

<form class="filter-form" method="GET" action="{{ route('pengguna.index') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email / NIM / nomor telepon">

    <select name="peran">
        <option value="">Semua peran</option>
        <option value="superadmin" @selected(request('peran') === 'superadmin')>Super Admin</option>
        <option value="admin" @selected(request('peran') === 'admin')>Admin</option>
        <option value="petugas" @selected(request('peran') === 'petugas')>Petugas Perpustakaan</option>
        <option value="pengguna" @selected(request('peran') === 'pengguna')>Anggota</option>
    </select>

    <button type="submit">Terapkan</button>
    <a href="{{ route('pengguna.index') }}">Reset</a>
</form>

<p class="info">Menampilkan {{ $pengguna->count() }} dari {{ $pengguna->total() }} pengguna.</p>

<table>
    <tr>
        <th>No</th><th>Nama</th><th>Email</th><th>NIM</th><th>Nomor Telepon</th><th>Alamat</th><th>Peran</th><th>Aksi</th>
    </tr>
    @forelse ($pengguna as $u)
        <tr>
            <td>{{ $pengguna->firstItem() + $loop->index }}</td>
            <td>{{ $u->nama }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->nim ?: '-' }}</td>
            <td>{{ $u->nomor_telepon ?: '-' }}</td>
            <td>{{ $u->alamat ?: '-' }}</td>
            <td>{{ $u->label_peran }}</td>
            <td>
                <a href="{{ route('pengguna.edit', $u) }}">Edit</a>
                @if ($u->getKey() !== auth()->id())
                    <form action="{{ route('pengguna.destroy', $u) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus pengguna ini?')">Hapus</button>
                    </form>
                @else
                    <small>(akun Anda)</small>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6">Tidak ada pengguna yang cocok.</td></tr>
    @endforelse
</table>

{{ $pengguna->links() }}
@endsection
