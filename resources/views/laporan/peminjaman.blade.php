@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@section('content')
<form class="filter-form no-print" method="GET" action="{{ route('laporan.peminjaman') }}">
    <label>Dari</label>
    <input type="date" name="dari" value="{{ request('dari') }}">
    <label>Sampai</label>
    <input type="date" name="sampai" value="{{ request('sampai') }}">

    <select name="status">
        <option value="">Semua status</option>
        @foreach (['diajukan', 'dipinjam', 'diserahkan', 'selesai', 'ditolak'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>

    <button type="submit">Terapkan</button>
    <a href="{{ route('laporan.peminjaman') }}">Reset</a>
    <a href="{{ route('laporan.index') }}">Menu Laporan</a>
</form>
@error('dari')<div class="error no-print">{{ $message }}</div>@enderror
@error('sampai')<div class="error no-print">{{ $message }}</div>@enderror

@include('laporan._tabel')
@endsection
