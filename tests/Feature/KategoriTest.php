<?php

namespace Tests\Feature;

use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    private function admin()
    {
        return $this->actingAs($this->buatPengguna('admin'));
    }

    public function test_admin_dapat_menambah_kategori_valid(): void
    {
        $this->admin()->post('/kategori', ['nama' => 'Teknologi'])->assertRedirect(route('kategori.index'));

        $this->assertDatabaseHas('kategori', ['nama' => 'Teknologi']);
    }

    public function test_nama_kategori_kosong_ditolak_validasi(): void
    {
        $this->admin()->post('/kategori', ['nama' => ''])->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('kategori', 0);
    }

    public function test_nama_kategori_tidak_boleh_kembar(): void
    {
        Kategori::create(['nama' => 'Sejarah']);

        $this->admin()->post('/kategori', ['nama' => 'Sejarah'])->assertSessionHasErrors('nama');

        $this->assertDatabaseCount('kategori', 1);
    }

    public function test_admin_dapat_menghapus_kategori(): void
    {
        $k = Kategori::create(['nama' => 'Sementara']);

        $this->admin()->delete(route('kategori.destroy', $k))->assertRedirect(route('kategori.index'));

        $this->assertDatabaseMissing('kategori', ['nama' => 'Sementara']);
    }

    public function test_daftar_kategori_dibagi_sepuluh_per_halaman(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Kategori::create(['nama' => 'Kategori ' . $i]);
        }

        $this->admin()->get('/kategori')
            ->assertStatus(200)
            ->assertViewHas('kategori', fn ($p) => $p->count() === 10 && $p->total() === 12);
    }
}
