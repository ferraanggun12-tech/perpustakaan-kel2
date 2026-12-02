@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<h1>Laporan</h1>

<table>
    <tr><th>Laporan</th><th>Keterangan</th><th>Aksi</th></tr>
    <tr>
        <td>Laporan Peminjaman</td>
        <td>Riwayat peminjaman per periode dan status, termasuk keterlambatan.</td>
        <td><a href="{{ route('laporan.peminjaman') }}">Buka</a></td>
    </tr>
    <tr>
        <td>Laporan Stok Buku</td>
        <td>Stok tiap buku, jumlah yang sedang dipinjam, dan yang dilaporkan rusak/hilang.</td>
        <td><a href="{{ route('laporan.stok') }}">Buka</a></td>
    </tr>
    <tr>
        <td>Laporan Kerusakan Buku</td>
        <td>Catatan buku rusak atau hilang beserta tingkat kerusakannya.</td>
        <td><a href="{{ route('laporan.kerusakan') }}">Buka</a></td>
    </tr>
</table>
@endsection
