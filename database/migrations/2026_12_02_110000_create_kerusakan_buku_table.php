<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerusakan_buku', function (Blueprint $table) {
            $table->id('id_kerusakan');
            $table->foreignId('id_buku')->constrained('buku', 'id_buku')->cascadeOnDelete();
            $table->foreignId('dilaporkan_oleh')->nullable()->constrained('pengguna', 'id_pengguna')->nullOnDelete();
            $table->date('tanggal');
            $table->enum('tingkat', ['ringan', 'sedang', 'berat', 'hilang']);
            $table->unsignedInteger('jumlah')->default(1);
            $table->text('keterangan')->nullable();
            $table->timestamp('dibuat_pada')->useCurrent();
            $table->timestamp('diperbarui_pada')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kerusakan_buku');
    }
};
