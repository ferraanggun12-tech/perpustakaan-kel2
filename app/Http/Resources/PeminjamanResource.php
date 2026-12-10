<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id_peminjaman,
            'status'          => $this->status,
            'tanggal_ajuan'   => $this->diajukan_pada,
            'batas_waktu'     => $this->batas_waktu,
            'tanggal_kembali' => $this->dikembalikan_pada,
            'catatan'         => $this->catatan,
            'pengguna'        => $this->whenLoaded('pengguna', fn () => [
                'id'   => $this->pengguna?->id_pengguna,
                'nama' => $this->pengguna?->nama,
                'nim'  => $this->pengguna?->nim,
            ]),
            'buku'            => $this->whenLoaded('buku', fn () => [
                'id'    => $this->buku?->id_buku,
                'judul' => $this->buku?->judul,
                'jenis' => $this->buku?->jenis,
            ]),
        ];
    }
}
