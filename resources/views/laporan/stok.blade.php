@extends('layouts.app')

@section('title', 'Laporan Stok Buku')

@section('content')
<form class="filter-form no-print" method="GET" action="{{ route('laporan.stok') }}">
    <select name="jenis">
        <option value="">Semua jenis</option>
        <option value="fisik" @selected(request('jenis') === 'fisik')>Buku fisik</option>
        <option value="ebook" @selected(request('jenis') === 'ebook')>E-book</option>
    </select>

    <label><input type="checkbox" name="menipis" value="1" @checked(request()->boolean('menipis'))> Hanya stok menipis (maks. 5)</label>

    <button type="submit">Terapkan</button>
    <a href="{{ route('laporan.stok') }}">Reset</a>
    <a href="{{ route('laporan.index') }}">Menu Laporan</a>
</form>

@include('laporan._tabel')
@endsection
