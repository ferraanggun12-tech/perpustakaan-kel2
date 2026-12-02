<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'superadmin@sibiner.test'],
            [
                'nama'       => 'Super Admin SIBINER',
                'kata_sandi' => Hash::make('password123'),
                'peran'      => 'superadmin',
            ]
        );
    }
}
