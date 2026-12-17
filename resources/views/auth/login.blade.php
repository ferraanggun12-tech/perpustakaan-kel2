
@extends('layouts.guest')

@section('title', 'Login')

@section('content')

<div class="login-container">

    <!-- PANEL KIRI -->
    <div class="login-left">

        <div class="login-brand">
            <div class="brand-icon">S</div>
            <span>SIBINER</span>
        </div>

        <div class="login-intro">
            <span class="intro-label">PERPUSTAKAAN DIGITAL</span>

            <h1>Selamat Datang<br>di Perpustakaan Kami.</h1>

            <p>
                Temukan berbagai koleksi buku dan sumber pengetahuan
                untuk mendukung kegiatan belajar, membaca, dan
                mengembangkan wawasan Anda.
            </p>

            <div class="login-features">

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Akses koleksi buku dengan mudah</span>
                </div>

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Peminjaman buku secara praktis</span>
                </div>

                <div class="feature-item">
                    <span class="feature-check">✓</span>
                    <span>Informasi peminjaman yang terorganisir</span>
                </div>

            </div>
        </div>

        <div class="login-footer-left">
            © {{ date('Y') }} SIBINER - Sistem Informasi Perpustakaan Digital
        </div>

    </div>


    <!-- PANEL KANAN -->
    <div class="login-right">

        <div class="login-form-container">

            <div class="login-heading">
                <span class="form-label">MASUK</span>

                <h2>Selamat datang kembali!</h2>

                <p>
                    Silakan masuk menggunakan akun Anda
                    untuk mengakses sistem perpustakaan.
                </p>
            </div>

            @if (session('status'))
                <div class="login-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="login-field">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        autocomplete="username"
                        required
                        autofocus
                    >

                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="login-field">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password Anda"
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="login-button">
                    Masuk
                    <span>→</span>
                </button>

            </form>

            <div class="login-bottom">
                Sistem Informasi Perpustakaan Digital SIBINER
            </div>

        </div>

    </div>

</div>

@endsection
