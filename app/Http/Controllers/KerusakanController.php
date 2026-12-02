<?php

namespace App\Http\Controllers;

use App\Exceptions\AturanBisnisException;
use App\Models\Buku;
use App\Models\Kerusakan;
use App\Services\KerusakanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KerusakanController extends Controller
{
    public function __construct(private KerusakanService $layanan)
    {
    }

    public function create()
    {
        $buku = Buku::where('jenis', '!=', 'ebook')->orderBy('judul')->get();

        return view('kerusakan.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku'    => 'required|exists:buku,id_buku',
            'tanggal'    => 'required|date|before_or_equal:today',
            'tingkat'    => ['required', Rule::in(['ringan', 'sedang', 'berat', 'hilang'])],
            'jumlah'     => 'required|integer|min:1|max:100',
            'keterangan' => 'nullable|string|max:500',
        ]);

        try {
            $this->layanan->catat(auth()->user(), $validated);
        } catch (AturanBisnisException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Kerusakan gagal dicatat. Silakan coba lagi.');
        }

        return redirect()
            ->route('laporan.kerusakan')
            ->with('success', 'Kerusakan buku berhasil dicatat.');
    }

    public function destroy(Kerusakan $kerusakan)
    {
        try {
            $this->layanan->hapus($kerusakan);
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('laporan.kerusakan')->with('error', 'Catatan gagal dihapus.');
        }

        return redirect()
            ->route('laporan.kerusakan')
            ->with('success', 'Catatan kerusakan dihapus.');
    }
}
