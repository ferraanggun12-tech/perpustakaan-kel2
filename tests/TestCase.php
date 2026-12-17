<?php

namespace Tests;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    // Penjaga: test tidak boleh menyentuh database asli
    protected function refreshApplication(): void
    {
        parent::refreshApplication();

        $db = config('database.connections.' . config('database.default') . '.database');
        if ($db !== 'perpustakaan_test') {
            throw new \RuntimeException("Test dihentikan: database '$db' bukan perpustakaan_test. Data asli tidak boleh disentuh.");
        }
    }

    // Membuat pengguna uji dengan peran tertentu (kata sandi: password123)
    protected function buatPengguna(string $peran = 'pengguna'): Pengguna
    {
        return Pengguna::create([
            'nama'      => 'Uji ' . $peran,
            'email'     => $peran . uniqid() . '@uji.test',
            'kata_sandi' => Hash::make('password123'),
            'peran'     => $peran,
        ]);
    }
}
