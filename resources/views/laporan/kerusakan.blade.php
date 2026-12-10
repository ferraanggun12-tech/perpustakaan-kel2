@extends('layouts.app')

@section('title', 'Laporan Kerusakan Buku')

@section('content')
@if (session('success'))
    <div class="alert no-print">{{ session('success') }}</div>
@endif
@if (session('error'))
    <div class="alert alert-error no-print">{{ session('error') }}</div>
@endif

<form class="filter-form no-print" method="GET" action="{{ route('laporan.kerusakan') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis">

    <span class="filter-item">
        <label>Dari</label>
        <input type="date" name="dari" value="{{ request('dari') }}">
    </span>
    <span class="filter-item">
        <label>Sampai</label>
        <input type="date" name="sampai" value="{{ request('sampai') }}">
    </span>

    <select name="tingkat">
        <option value="">Semua tingkat</option>
        @foreach (['ringan', 'sedang', 'berat', 'hilang'] as $t)
            <option value="{{ $t }}" @selected(request('tingkat') === $t)>{{ ucfirst($t) }}</option>
        @endforeach
    </select>

    <button type="submit">Terapkan</button>
    <a href="{{ route('laporan.kerusakan') }}">Reset</a>
    <a href="{{ route('laporan.index') }}">Menu Laporan</a>
    <a href="{{ route('kerusakan.create') }}">Catat Kerusakan</a>
</form>
@error('search')<div class="error no-print">{{ $message }}</div>@enderror
@error('dari')<div class="error no-print">{{ $message }}</div>@enderror
@error('sampai')<div class="error no-print">{{ $message }}</div>@enderror

@include('laporan._tabel', ['hapusRute' => 'kerusakan.destroy'])
@endsection
