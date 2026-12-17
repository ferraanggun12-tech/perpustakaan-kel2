<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_boleh_membuka_daftar_buku(): void
    {
        $this->get('/buku')->assertRedirect('/login');
    }

    public function test_anggota_ditolak_membuka_kelola_pengguna(): void
    {
        $this->actingAs($this->buatPengguna('pengguna'))->get('/pengguna')->assertStatus(403);
    }

    public function test_admin_ditolak_membuka_kelola_pengguna(): void
    {
        $this->actingAs($this->buatPengguna('admin'))->get('/pengguna')->assertStatus(403);
    }

    public function test_superadmin_boleh_membuka_kelola_pengguna(): void
    {
        $this->actingAs($this->buatPengguna('superadmin'))->get('/pengguna')->assertStatus(200);
    }

    public function test_anggota_ditolak_membuka_kategori(): void
    {
        $this->actingAs($this->buatPengguna('pengguna'))->get('/kategori')->assertStatus(403);
    }

    public function test_laporan_hanya_untuk_admin_dan_superadmin(): void
    {
        $this->actingAs($this->buatPengguna('admin'))->get('/laporan')->assertStatus(200);
        $this->actingAs($this->buatPengguna('petugas'))->get('/laporan')->assertStatus(403);
        $this->actingAs($this->buatPengguna('pengguna'))->get('/laporan')->assertStatus(403);
    }

    public function test_hanya_anggota_yang_boleh_mengajukan_peminjaman(): void
    {
        $this->actingAs($this->buatPengguna('pengguna'))->get('/peminjaman/create')->assertStatus(200);
        $this->actingAs($this->buatPengguna('admin'))->get('/peminjaman/create')->assertStatus(403);
    }
}
