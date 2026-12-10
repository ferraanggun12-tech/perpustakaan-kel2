<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use Carbon\Carbon;

class DashboardController extends Controller
{
    private const STATUS = ['diajukan', 'dipinjam', 'diserahkan', 'selesai', 'ditolak'];

    public function index()
    {
        $staf = auth()->user()->isStaf();

        // Staf melihat semua data, anggota hanya miliknya
        $milik = fn ($q) => $staf ? $q : $q->where('id_pengguna', auth()->id());

        $jumlahBuku = Buku::count();
        $jumlahEbook = Buku::where('jenis', 'ebook')->count();
        $jumlahFisik = Buku::where('jenis', 'fisik')->count();
        $jumlahKategori = Kategori::count();
        $jumlahPeminjaman = $milik(Peminjaman::query())->count();
        $menunggu = $milik(Peminjaman::query()->whereIn('status', ['diajukan', 'diserahkan']))->count();

        // Jumlah peminjaman per status
        $hitung = $milik(Peminjaman::query())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $perStatus = collect(self::STATUS)->mapWithKeys(fn ($s) => [$s => (int) ($hitung[$s] ?? 0)]);

        $terlambat = $milik(
            Peminjaman::query()->where('status', 'dipinjam')->whereDate('batas_waktu', '<', today())
        )->count();

        // Daftar perhatian: berbeda menurut peran
        if ($staf) {
            $judulPerhatian = 'STOK MENIPIS';
            $kolomPerhatian = ['Buku', 'Stok'];
            $kosongPerhatian = 'Semua stok buku fisik aman.';
            $perhatian = Buku::where('jenis', '!=', 'ebook')
                ->where('stok', '<=', 5)
                ->orderBy('stok')
                ->orderBy('judul')
                ->take(5)
                ->get()
                ->map(fn ($b) => [$b->judul, $b->stok]);
        } else {
            $judulPerhatian = 'JATUH TEMPO';
            $kolomPerhatian = ['Buku', 'Batas waktu'];
            $kosongPerhatian = 'Tidak ada pinjaman aktif.';
            $perhatian = Peminjaman::with('buku')
                ->where('id_pengguna', auth()->id())
                ->whereIn('status', ['dipinjam', 'diserahkan'])
                ->orderBy('batas_waktu')
                ->take(5)
                ->get()
                ->map(fn ($p) => [
                    $p->buku->judul ?? '-',
                    $p->batas_waktu ? Carbon::parse($p->batas_waktu)->translatedFormat('d M Y') : '-',
                ]);
        }

        $terbaru = $milik(Peminjaman::with(['pengguna', 'buku']))
            ->orderByDesc('diajukan_pada')
            ->take(5)
            ->get();

        $grafik = collect(range(5, 0))->map(function ($i) use ($milik) {
            $bulan = now()->subMonths($i)->startOfMonth();
            return [
                'label'  => $bulan->format('M'),
                'jumlah' => $milik(Peminjaman::query())
                    ->whereYear('diajukan_pada', $bulan->year)
                    ->whereMonth('diajukan_pada', $bulan->month)
                    ->count(),
            ];
        });
        $maks = max(1, $grafik->max('jumlah'));

        return view('dashboard', compact(
            'staf',
            'jumlahBuku',
            'jumlahEbook',
            'jumlahFisik',
            'jumlahKategori',
            'jumlahPeminjaman',
            'menunggu',
            'perStatus',
            'terlambat',
            'judulPerhatian',
            'kolomPerhatian',
            'kosongPerhatian',
            'perhatian',
            'terbaru',
            'grafik',
            'maks'
        ));
    }
}
