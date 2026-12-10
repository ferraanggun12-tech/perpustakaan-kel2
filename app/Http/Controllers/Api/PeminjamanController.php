<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AturanBisnisException;
use App\Http\Controllers\Controller;
use App\Http\Resources\PeminjamanResource;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Service yang sama dengan controller web: aturan bisnis tidak diduplikasi
    public function __construct(private PeminjamanService $layanan)
    {
    }

    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:' . implode(',', array_keys(PeminjamanService::TRANSISI)),
        ]);

        $user = $request->user();

        $data = Peminjaman::with(['pengguna', 'buku'])
            // Anggota hanya melihat peminjamannya sendiri
            ->when(!$user->isStaf(), fn ($q) => $q->where('id_pengguna', $user->getKey()))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $kata = $request->search;
                $query->whereHas('buku', function ($b) use ($kata) {
                    $b->where(function ($w) use ($kata) {
                        $w->where('judul', 'like', "%{$kata}%")
                          ->orWhere('penulis', 'like', "%{$kata}%");
                    });
                });
            })
            ->orderByDesc('diajukan_pada')
            ->paginate(10)
            ->withQueryString();

        return PeminjamanResource::collection($data)->additional(['success' => true]);
    }

    public function show(Request $request, Peminjaman $peminjaman)
    {
        $user = $request->user();

        abort_unless(
            $user->isStaf() || $peminjaman->id_pengguna === $user->getKey(),
            403,
            'Anda tidak berhak melihat peminjaman ini.'
        );

        return (new PeminjamanResource($peminjaman->load(['pengguna', 'buku'])))
            ->additional(['success' => true]);
    }

    // Anggota mengajukan peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'catatan' => 'nullable|string|max:500',
        ]);

        try {
            $p = $this->layanan->ajukan($request->user(), (int) $validated['id_buku'], $validated['catatan'] ?? null);
        } catch (AturanBisnisException $e) {
            return $this->gagal('id_buku', $e);
        }

        return (new PeminjamanResource($p->load(['pengguna', 'buku'])))
            ->additional(['success' => true, 'message' => 'Peminjaman berhasil diajukan.'])
            ->response()
            ->setStatusCode(201);
    }

    // Staf mengubah status (setujui, tolak, tandai dikembalikan)
    public function ubahStatus(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'status'      => 'required|in:' . implode(',', array_keys(PeminjamanService::TRANSISI)),
            'batas_waktu' => 'nullable|date',
            'catatan'     => 'nullable|string|max:500',
        ]);

        try {
            $p = $this->layanan->ubahStatus(
                $peminjaman,
                $validated['status'],
                $request->user()->getKey(),
                $validated['batas_waktu'] ?? null,
                $validated['catatan'] ?? null
            );
        } catch (AturanBisnisException $e) {
            return $this->gagal('status', $e);
        }

        return (new PeminjamanResource($p->load(['pengguna', 'buku'])))
            ->additional(['success' => true, 'message' => 'Status peminjaman berhasil diperbarui.']);
    }

    // Anggota mengembalikan buku miliknya
    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        abort_unless($peminjaman->id_pengguna === $request->user()->getKey(), 403, 'Ini bukan peminjaman Anda.');

        if ($peminjaman->status !== 'dipinjam') {
            return $this->gagal('status', new AturanBisnisException('Buku ini tidak sedang dipinjam.'));
        }

        $ebook = $peminjaman->buku->jenis === 'ebook';

        try {
            $p = $this->layanan->ubahStatus($peminjaman, $ebook ? 'selesai' : 'diserahkan', $request->user()->getKey());
        } catch (AturanBisnisException $e) {
            return $this->gagal('status', $e);
        }

        return (new PeminjamanResource($p->load(['pengguna', 'buku'])))
            ->additional([
                'success' => true,
                'message' => $ebook
                    ? 'E-book berhasil dikembalikan.'
                    : 'Pengembalian dicatat. Serahkan buku ke petugas untuk dikonfirmasi.',
            ]);
    }

    private function gagal(string $kolom, AturanBisnisException $e)
    {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'errors'  => [$kolom => [$e->getMessage()]],
        ], 422);
    }
}
