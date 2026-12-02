<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pengguna MODIFY peran ENUM('superadmin','admin','petugas','pengguna') NOT NULL DEFAULT 'pengguna'");
    }

    public function down(): void
    {
        DB::table('pengguna')->where('peran', 'superadmin')->update(['peran' => 'admin']);
        DB::statement("ALTER TABLE pengguna MODIFY peran ENUM('admin','petugas','pengguna') NOT NULL DEFAULT 'pengguna'");
    }
};
