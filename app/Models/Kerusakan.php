<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kerusakan extends Model
{
    protected $table = 'kerusakan_buku';
    protected $primaryKey = 'id_kerusakan';
    protected $fillable = ['id_buku', 'dilaporkan_oleh', 'tanggal', 'tingkat', 'jumlah', 'keterangan'];

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    public function pelapor()
    {
        return $this->belongsTo(Pengguna::class, 'dilaporkan_oleh', 'id_pengguna');
    }
}
