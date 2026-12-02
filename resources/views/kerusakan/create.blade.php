@extends('layouts.app')

@section('title', 'Catat Kerusakan Buku')

@section('content')
<h1>Catat Kerusakan Buku</h1>

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<form action="{{ route('kerusakan.store') }}" method="POST">
    @csrf

    <label>Buku (fisik)</label>
    <select name="id_buku">
        <option value="">-- Pilih buku --</option>
        @foreach ($buku as $b)
            <option value="{{ $b->id_buku }}" @selected(old('id_buku') == $b->id_buku)>{{ $b->judul }} (stok {{ $b->stok }})</option>
        @endforeach
    </select>
    @error('id_buku')<div class="error">{{ $message }}</div>@enderror

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}">
    @error('tanggal')<div class="error">{{ $message }}</div>@enderror

    <label>Tingkat kerusakan</label>
    <select name="tingkat">
        @foreach (['ringan' => 'Ringan', 'sedang' => 'Sedang', 'berat' => 'Berat (stok berkurang)', 'hilang' => 'Hilang (stok berkurang)'] as $nilai => $label)
            <option value="{{ $nilai }}" @selected(old('tingkat') === $nilai)>{{ $label }}</option>
        @endforeach
    </select>
    @error('tingkat')<div class="error">{{ $message }}</div>@enderror

    <label>Jumlah eksemplar</label>
    <input type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}">
    @error('jumlah')<div class="error">{{ $message }}</div>@enderror

    <label>Keterangan</label>
    <textarea name="keterangan">{{ old('keterangan') }}</textarea>
    @error('keterangan')<div class="error">{{ $message }}</div>@enderror

    <button type="submit">Simpan</button>
</form>
@endsection
