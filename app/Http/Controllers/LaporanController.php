<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kerusakan;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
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
        [$kolom, $baris, $periode] = $this->dataPeminjaman($request);

        return view('laporan.peminjaman', [
            'judul'   => 'Laporan Peminjaman',
            'periode' => $periode,
            'kolom'   => $kolom,
            'baris'   => $baris,
            'unduh'   => route('laporan.peminjaman.xlsx', $request->query()),
        ]);
    }

    public function peminjamanXlsx(Request $request)
    {
        [$kolom, $baris, $periode] = $this->dataPeminjaman($request);

        return $this->unduh('laporan-peminjaman', 'Laporan Peminjaman', $periode, $kolom, $baris);
    }

    private function dataPeminjaman(Request $request): array
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
            'status' => 'nullable|in:' . implode(',', self::STATUS),
        ]);

        $data = Peminjaman::with(['pengguna', 'buku'])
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

        $periode = $this->periode($request);
        if ($request->filled('status')) {
            $periode .= ' | Status: ' . ucfirst($request->status);
        }

        return [$kolom, $baris, $periode];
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
        [$kolom, $baris, $periode] = $this->dataStok($request);

        return view('laporan.stok', [
            'judul'   => 'Laporan Stok Buku',
            'periode' => $periode,
            'kolom'   => $kolom,
            'baris'   => $baris,
            'unduh'   => route('laporan.stok.xlsx', $request->query()),
        ]);
    }

    public function stokXlsx(Request $request)
    {
        [$kolom, $baris, $periode] = $this->dataStok($request);

        return $this->unduh('laporan-stok-buku', 'Laporan Stok Buku', $periode, $kolom, $baris);
    }

    private function dataStok(Request $request): array
    {
        $request->validate([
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

        $periode = 'Per tanggal ' . now()->translatedFormat('d M Y');
        if ($menipis) {
            $periode .= ' | Stok menipis (maks. ' . self::BATAS_STOK_MENIPIS . ')';
        }

        return [$kolom, $baris, $periode];
    }

    // ---------- Laporan Kerusakan Buku ----------
    public function kerusakan(Request $request)
    {
        [$kolom, $baris, $periode, $ids] = $this->dataKerusakan($request);

        return view('laporan.kerusakan', [
            'judul'   => 'Laporan Kerusakan Buku',
            'periode' => $periode,
            'kolom'   => $kolom,
            'baris'   => $baris,
            'ids'     => $ids,
            'unduh'   => route('laporan.kerusakan.xlsx', $request->query()),
        ]);
    }

    public function kerusakanXlsx(Request $request)
    {
        [$kolom, $baris, $periode] = $this->dataKerusakan($request);

        return $this->unduh('laporan-kerusakan-buku', 'Laporan Kerusakan Buku', $periode, $kolom, $baris);
    }

    private function dataKerusakan(Request $request): array
    {
        $request->validate([
            'dari'    => 'nullable|date',
            'sampai'  => 'nullable|date|after_or_equal:dari',
            'tingkat' => 'nullable|in:' . implode(',', self::TINGKAT),
        ]);

        $data = Kerusakan::with(['buku', 'pelapor'])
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

        $periode = $this->periode($request);
        if ($request->filled('tingkat')) {
            $periode .= ' | Tingkat: ' . ucfirst($request->tingkat);
        }

        return [$kolom, $baris, $periode, $data->pluck('id_kerusakan')->all()];
    }

    // ---------- Pembantu bersama ----------
    private function tanggal($nilai): ?string
    {
        return $nilai ? Carbon::parse($nilai)->translatedFormat('d M Y') : null;
    }

    private function periode(Request $request): string
    {
        $dari = $request->filled('dari') ? Carbon::parse($request->dari)->translatedFormat('d M Y') : null;
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->translatedFormat('d M Y') : null;

        return match (true) {
            $dari && $sampai => "Periode: {$dari} s/d {$sampai}",
            (bool) $dari     => "Periode: mulai {$dari}",
            (bool) $sampai   => "Periode: sampai {$sampai}",
            default          => 'Periode: semua data',
        };
    }

    private function unduh(string $namaBerkas, string $judul, string $periode, array $kolom, array $baris)
    {
        $xls = new Spreadsheet();
        $sheet = $xls->getActiveSheet();
        $sheet->setTitle(mb_substr($judul, 0, 31));

        $kolom = array_merge(['No'], $kolom);
        $baris = array_map(fn ($b, $i) => array_merge([$i + 1], $b), $baris, array_keys($baris));
        $akhir = Coordinate::stringFromColumnIndex(count($kolom));

        $sheet->setCellValue('A1', 'Perpustakaan Digital SIBINER - ' . $judul);
        $sheet->setCellValue('A2', $periode);
        $sheet->setCellValue('A3', 'Dicetak: ' . now()->translatedFormat('d M Y H:i') . ' oleh ' . auth()->user()->nama);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $sheet->fromArray($kolom, null, 'A5');
        if ($baris) {
            $sheet->fromArray($baris, null, 'A6');
        }

        $sheet->getStyle("A5:{$akhir}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle("A5:{$akhir}5")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('205D98');
        $sheet->freezePane('A6');

        for ($i = 1; $i <= count($kolom); $i++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($i))->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($xls) {
            (new Xlsx($xls))->save('php://output');
        }, $namaBerkas . '-' . now()->format('Ymd') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
