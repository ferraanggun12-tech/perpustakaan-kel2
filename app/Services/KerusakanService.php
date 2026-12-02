<?php

namespace App\Services;

use App\Exceptions\AturanBisnisException;
use App\Models\Buku;
use App\Models\Kerusakan;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;

class KerusakanService
{
    // Tingkat yang membuat buku tidak dapat dipinjam lagi, sehingga stok berkurang
    private const MENGURANGI_STOK = ['berat', 'hilang'];

    public function catat(Pengguna $pelapor, array $data): Kerusakan
    {
        return DB::transaction(function () use ($pelapor, $data) {
            $buku = Buku::lockForUpdate()->findOrFail($data['id_buku']);

            if ($buku->jenis === 'ebook') {
                throw new AturanBisnisException('Kerusakan hanya dapat dicatat untuk buku fisik.');
            }

            if (in_array($data['tingkat'], self::MENGURANGI_STOK, true)) {
                if ($buku->stok < $data['jumlah']) {
                    throw new AturanBisnisException('Jumlah melebihi stok tersedia (' . $buku->stok . ').');
                }
                $buku->decrement('stok', $data['jumlah']);
            }

            return Kerusakan::create([
                'id_buku'         => $buku->getKey(),
                'dilaporkan_oleh' => $pelapor->getKey(),
                'tanggal'         => $data['tanggal'],
                'tingkat'         => $data['tingkat'],
                'jumlah'          => $data['jumlah'],
                'keterangan'      => $data['keterangan'] ?? null,
            ]);
        });
    }

    // Menghapus catatan yang salah input: stok dikembalikan bila sebelumnya dikurangi
    public function hapus(Kerusakan $kerusakan): void
    {
        DB::transaction(function () use ($kerusakan) {
            $k = Kerusakan::lockForUpdate()->findOrFail($kerusakan->getKey());

            if (in_array($k->tingkat, self::MENGURANGI_STOK, true)) {
                Buku::findOrFail($k->id_buku)->increment('stok', $k->jumlah);
            }

            $k->delete();
        });
    }
}
