<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kerusakan;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    private const STATUS = ['diajukan', 'dipinjam', 'diserahkan', 'selesai', 'ditolak'];
    private const TINGKAT = ['ringan', 'sedang', 'berat', 'hilang'];
    private const BATAS_STOK_MENIPIS = 5;

    public function index()
    {
        return view('laporan.index');
    }

    // ---------- Laporan Peminjaman ----------
    public function peminjaman(Request $request)
    {
        return view('laporan.peminjaman', $this->halaman($this->dataPeminjaman($request), $request) + [
            'judul' => 'Laporan Peminjaman',
            'unduh' => route('laporan.peminjaman.xlsx', $request->query()),
        ]);
    }

    public function peminjamanXlsx(Request $request)
    {
        return $this->unduh('laporan-peminjaman', 'Laporan Peminjaman', $this->dataPeminjaman($request));
    }

    private function dataPeminjaman(Request $request): array
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'status' => 'nullable|in:' . implode(',', self::STATUS),
        ]);

        $data = Peminjaman::with(['pengguna', 'buku'])
            ->when($request->filled('search'), fn ($q) => $q->whereHas('buku', fn ($b) => $this->cariBuku($b, $request->search)))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('diajukan_pada', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('diajukan_pada', '<=', $request->sampai))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('diajukan_pada')
            ->get();

        $kolom = ['Peminjam', 'NIM', 'Judul Buku', 'Jenis', 'Tanggal Ajuan', 'Status', 'Batas Waktu', 'Tanggal Kembali', 'Terlambat (hari)'];

        $baris = $data->map(fn ($p) => [
            $p->pengguna->nama ?? null,
            $p->pengguna->nim ?? null,
            $p->buku->judul ?? null,
            ($p->buku->jenis ?? '') === 'ebook' ? 'E-book' : 'Buku fisik',
            $this->tanggal($p->diajukan_pada),
            ucfirst($p->status),
            $this->tanggal($p->batas_waktu),
            $this->tanggal($p->dikembalikan_pada),
            $this->hariTerlambat($p),
        ])->all();

        // Ringkasan
        $ringkasan = ['Total' => $data->count()];
        foreach (self::STATUS as $s) {
            $ringkasan[ucfirst($s)] = $data->where('status', $s)->count();
        }
        $ringkasan['Terlambat'] = collect($baris)->filter(fn ($b) => ($b[8] ?? 0) > 0)->count();

        $periode = $this->periode($request);
        if ($request->filled('status')) {
            $periode .= ' | Status: ' . ucfirst($request->status);
        }

        return compact('kolom', 'baris', 'periode', 'ringkasan');
    }

    private function hariTerlambat(Peminjaman $p): ?int
    {
        if (!$p->batas_waktu || !in_array($p->status, ['dipinjam', 'diserahkan', 'selesai'], true)) {
            return null;
        }

        $batas = Carbon::parse($p->batas_waktu)->endOfDay();
        $akhir = $p->dikembalikan_pada ? Carbon::parse($p->dikembalikan_pada) : now();

        if ($akhir->lessThanOrEqualTo($batas)) {
            return 0;
        }

        return (int) ceil(($akhir->getTimestamp() - $batas->getTimestamp()) / 86400);
    }

    // ---------- Laporan Stok Buku ----------
    public function stok(Request $request)
    {
        return view('laporan.stok', $this->halaman($this->dataStok($request), $request) + [
            'judul' => 'Laporan Stok Buku',
            'unduh' => route('laporan.stok.xlsx', $request->query()),
        ]);
    }

    public function stokXlsx(Request $request)
    {
        return $this->unduh('laporan-stok-buku', 'Laporan Stok Buku', $this->dataStok($request));
    }

    private function dataStok(Request $request): array
    {
        $request->validate([
            'search'  => 'nullable|string|max:100',
            'jenis'   => 'nullable|in:ebook,fisik',
            'menipis' => 'nullable|boolean',
        ]);

        $dipinjam = Peminjaman::selectRaw('id_buku, COUNT(*) as total')
            ->whereIn('status', ['dipinjam', 'diserahkan'])
            ->groupBy('id_buku')
            ->pluck('total', 'id_buku');

        $rusak = Kerusakan::selectRaw('id_buku, SUM(jumlah) as total')
            ->groupBy('id_buku')
            ->pluck('total', 'id_buku');

        $menipis = $request->boolean('menipis');

        $buku = Buku::with('kategori')
            ->when($request->filled('search'), fn ($q) => $this->cariBuku($q, $request->search))
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->when($menipis, fn ($q) => $q->where('jenis', '!=', 'ebook')->where('stok', '<=', self::BATAS_STOK_MENIPIS))
            ->orderBy('judul')
            ->get();

        $kolom = ['Judul', 'Penulis', 'Kategori', 'Jenis', 'Stok', 'Sedang Dipinjam', 'Dilaporkan Rusak/Hilang'];

        $baris = $buku->map(fn ($b) => [
            $b->judul,
            $b->penulis,
            $b->kategori->nama ?? null,
            $b->jenis === 'ebook' ? 'E-book' : 'Buku fisik',
            $b->jenis === 'ebook' ? null : $b->stok,
            (int) ($dipinjam[$b->id_buku] ?? 0),
            (int) ($rusak[$b->id_buku] ?? 0),
        ])->all();

        // Ringkasan
        $fisik = $buku->where('jenis', '!=', 'ebook');
        $ringkasan = [
            'Total judul'             => $buku->count(),
            'Total stok buku fisik'   => (int) $fisik->sum('stok'),
            'Judul stok menipis'      => $fisik->filter(fn ($b) => $b->stok <= self::BATAS_STOK_MENIPIS)->count(),
            'Sedang dipinjam'         => (int) $buku->sum(fn ($b) => (int) ($dipinjam[$b->id_buku] ?? 0)),
            'Dilaporkan rusak/hilang' => (int) $buku->sum(fn ($b) => (int) ($rusak[$b->id_buku] ?? 0)),
        ];

        $periode = 'Per tanggal ' . now()->translatedFormat('d M Y');
        if ($request->filled('search')) {
            $periode .= ' | Pencarian: ' . $request->search;
        }
        if ($menipis) {
            $periode .= ' | Stok menipis (maks. ' . self::BATAS_STOK_MENIPIS . ')';
        }

        return compact('kolom', 'baris', 'periode', 'ringkasan');
    }

    // ---------- Laporan Kerusakan Buku ----------
    public function kerusakan(Request $request)
    {
        return view('laporan.kerusakan', $this->halaman($this->dataKerusakan($request), $request) + [
            'judul' => 'Laporan Kerusakan Buku',
            'unduh' => route('laporan.kerusakan.xlsx', $request->query()),
        ]);
    }

    public function kerusakanXlsx(Request $request)
    {
        return $this->unduh('laporan-kerusakan-buku', 'Laporan Kerusakan Buku', $this->dataKerusakan($request));
    }

    private function dataKerusakan(Request $request): array
    {
        $request->validate([
            'search'  => 'nullable|string|max:100',
            'dari'    => 'nullable|date',
            'sampai'  => 'nullable|date|after_or_equal:dari',
            'tingkat' => 'nullable|in:' . implode(',', self::TINGKAT),
        ]);

        $data = Kerusakan::with(['buku', 'pelapor'])
            ->when($request->filled('search'), fn ($q) => $q->whereHas('buku', fn ($b) => $this->cariBuku($b, $request->search)))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->when($request->filled('tingkat'), fn ($q) => $q->where('tingkat', $request->tingkat))
            ->orderBy('tanggal')
            ->get();

        $kolom = ['Tanggal', 'Judul Buku', 'Tingkat', 'Jumlah', 'Keterangan', 'Dilaporkan Oleh'];

        $baris = $data->map(fn ($k) => [
            $this->tanggal($k->tanggal),
            $k->buku->judul ?? null,
            ucfirst($k->tingkat),
            $k->jumlah,
            $k->keterangan,
            $k->pelapor->nama ?? null,
        ])->all();

        // Ringkasan
        $ringkasan = [
            'Total catatan'   => $data->count(),
            'Total eksemplar' => (int) $data->sum('jumlah'),
        ];
        foreach (self::TINGKAT as $t) {
            $ringkasan['Eksemplar ' . $t] = (int) $data->where('tingkat', $t)->sum('jumlah');
        }

        $periode = $this->periode($request);
        if ($request->filled('tingkat')) {
            $periode .= ' | Tingkat: ' . ucfirst($request->tingkat);
        }

        $ids = $data->pluck('id_kerusakan')->all();

        return compact('kolom', 'baris', 'periode', 'ringkasan', 'ids');
    }

    // ---------- Pembantu bersama ----------
    // Membagi baris laporan menjadi halaman berisi 10 data, seperti pada Kelola Buku
    private function halaman(array $d, Request $request, int $perHalaman = 10): array
    {
        $total = count($d['baris']);
        $terakhir = max(1, (int) ceil($total / $perHalaman));
        $halaman = min(max(1, (int) $request->query('page', 1)), $terakhir);

        $d['baris'] = new LengthAwarePaginator(
            array_slice($d['baris'], ($halaman - 1) * $perHalaman, $perHalaman, true),
            $total,
            $perHalaman,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return $d;
    }

    // Pencarian judul/penulis, dipakai query Buku maupun relasi buku
    private function cariBuku($query, string $kata)
    {
        return $query->where(function ($w) use ($kata) {
            $w->where('judul', 'like', "%{$kata}%")
              ->orWhere('penulis', 'like', "%{$kata}%");
        });
    }

    private function tanggal($nilai): ?string
    {
        return $nilai ? Carbon::parse($nilai)->translatedFormat('d M Y') : null;
    }

    private function periode(Request $request): string
    {
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->translatedFormat('d M Y') : null;
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->translatedFormat('d M Y') : null;

        $teks = match (true) {
            $dari && $sampai => "Periode: {$dari} s/d {$sampai}",
            (bool) $dari     => "Periode: mulai {$dari}",
            (bool) $sampai   => "Periode: sampai {$sampai}",
            default          => 'Periode: semua data',
        };

        if ($request->filled('search')) {
            $teks .= ' | Pencarian: ' . $request->search;
        }

        return $teks;
    }

    private function unduh(string $namaBerkas, string $judul, array $d)
    {
        $kolom = array_merge(['No'], $d['kolom']);
        $baris = array_map(fn ($b, $i) => array_merge([$i + 1], $b), $d['baris'], array_keys($d['baris']));
        $akhir = Coordinate::stringFromColumnIndex(count($kolom));

        $ringkasan = [];
        foreach ($d['ringkasan'] as $label => $nilai) {
            $ringkasan[] = $label . ': ' . $nilai;
        }

        $xls = new Spreadsheet();
        $sheet = $xls->getActiveSheet();
        $sheet->setTitle(mb_substr($judul, 0, 31));

        $sheet->setCellValue('A1', 'Perpustakaan Digital SIBINER - ' . $judul);
        $sheet->setCellValue('A2', $d['periode']);
        $sheet->setCellValue('A3', 'Dicetak: ' . now()->translatedFormat('d M Y H:i') . ' oleh ' . auth()->user()->nama);
        $sheet->setCellValue('A4', 'Ringkasan - ' . implode(' | ', $ringkasan));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A4')->getFont()->setBold(true);

        $sheet->fromArray($kolom, null, 'A6');
        if ($baris) {
            $sheet->fromArray($baris, null, 'A7');
        }

        $sheet->getStyle("A6:{$akhir}6")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A6:{$akhir}6")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('205D98');
        $sheet->freezePane('A7');

        for ($i = 2; $i <= count($kolom); $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }
        $sheet->getColumnDimension('A')->setWidth(6);

        return response()->streamDownload(function () use ($xls) {
            (new Xlsx($xls))->save('php://output');
        }, $namaBerkas . '-' . now()->format('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}

