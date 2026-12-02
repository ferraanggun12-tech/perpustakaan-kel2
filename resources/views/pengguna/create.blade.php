@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<h1>Tambah Pengguna</h1>

<form action="{{ route('pengguna.store') }}" method="POST">
    @csrf
    @include('pengguna._form', ['pengguna' => null])
    <button type="submit">Simpan</button>
</form>
@endsection
