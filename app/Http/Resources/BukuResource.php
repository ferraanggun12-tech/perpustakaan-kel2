<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BukuResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id_buku,
            'judul'     => $this->judul,
            'penulis'   => $this->penulis,
            'jenis'     => $this->jenis,
            'deskripsi' => $this->deskripsi,
            'stok'      => $this->jenis === 'ebook' ? null : $this->stok,
            'sampul'    => $this->sampul_url,
            'kategori'  => $this->whenLoaded('kategori', fn () => [
                'id'   => $this->kategori?->id_kategori,
                'nama' => $this->kategori?->nama,
            ]),
        ];
    }
}
