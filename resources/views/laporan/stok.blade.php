@extends('layouts.app')

@section('title', 'Laporan Stok Buku')

@section('content')
<form class="filter-form no-print" method="GET" action="{{ route('laporan.stok') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis">

    <select name="jenis">
        <option value="">Semua jenis</option>
        <option value="fisik" @selected(request('jenis') === 'fisik')>Buku fisik</option>
        <option value="ebook" @selected(request('jenis') === 'ebook')>E-book</option>
    </select>

    <span class="filter-item">
        <input type="checkbox" id="menipis" name="menipis" value="1" @checked(request()->boolean('menipis'))>
        <label for="menipis">Hanya stok menipis (maks. 5)</label>
    </span>

    <button type="submit">Terapkan</button>
    <a href="{{ route('laporan.stok') }}">Reset</a>
    <a href="{{ route('laporan.index') }}">Menu Laporan</a>
</form>
@error('search')<div class="error no-print">{{ $message }}</div>@enderror

@include('laporan._tabel')
@endsection
