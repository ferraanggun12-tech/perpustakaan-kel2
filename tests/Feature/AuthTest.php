<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_membuka_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_pengguna_yang_login_dapat_membuka_dashboard(): void
    {
        $u = $this->buatPengguna('pengguna');

        $this->actingAs($u)->get('/dashboard')->assertStatus(200);
    }

    public function test_login_dengan_kata_sandi_benar_berhasil(): void
    {
        $u = $this->buatPengguna('admin');

        $this->post('/login', ['email' => $u->email, 'password' => 'password123'])->assertRedirect();

        $this->assertAuthenticatedAs($u);
    }

    public function test_login_dengan_kata_sandi_salah_ditolak(): void
    {
        $u = $this->buatPengguna('admin');

        $this->post('/login', ['email' => $u->email, 'password' => 'salah-total']);

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $u = $this->buatPengguna('pengguna');

        $this->actingAs($u)->post('/logout')->assertRedirect();

        $this->assertGuest();
    }
}
