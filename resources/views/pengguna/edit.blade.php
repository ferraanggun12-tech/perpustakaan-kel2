@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
<h1>Ubah Pengguna</h1>

<form action="{{ route('pengguna.update', $pengguna) }}" method="POST">
    @csrf
    @method('PUT')
    @include('pengguna._form', ['pengguna' => $pengguna])
    <button type="submit">Update</button>
</form>
@endsection
