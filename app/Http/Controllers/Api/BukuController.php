<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BukuResource;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search'      => 'nullable|string|max:100',
            'jenis'       => 'nullable|in:ebook,fisik',
            'id_kategori' => 'nullable|exists:kategori,id_kategori',
        ]);

        $buku = Buku::with('kategori')
            ->when($request->filled('search'), function ($query) use ($request) {
                $kata = $request->search;
                $query->where(function ($q) use ($kata) {
                    $q->where('judul', 'like', "%{$kata}%")
                      ->orWhere('penulis', 'like', "%{$kata}%");
                });
            })
            ->when($request->filled('jenis'), fn ($q) => $q->where('jenis', $request->jenis))
            ->when($request->filled('id_kategori'), fn ($q) => $q->where('id_kategori', $request->id_kategori))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return BukuResource::collection($buku)->additional(['success' => true]);
    }

    public function show(Buku $buku)
    {
        return (new BukuResource($buku->load('kategori')))->additional(['success' => true]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori'   => 'required|exists:kategori,id_kategori',
            'judul'         => 'required|string|max:255',
            'penulis'       => 'required|string|max:255',
            'jenis'         => 'required|in:ebook,fisik',
            'deskripsi'     => 'nullable|string',
            'stok'          => 'nullable|integer|min:0',
            'gambar_sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar_sampul')) {
            $validated['gambar_sampul'] = Buku::simpanSampul($request->file('gambar_sampul'));
        }

        $buku = Buku::create($validated);

        return (new BukuResource($buku->load('kategori')))
            ->additional(['success' => true, 'message' => 'Buku berhasil dibuat.'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Buku $buku)
    {
        // "sometimes" membuat PATCH boleh mengirim sebagian field saja
        $validated = $request->validate([
            'id_kategori'   => 'sometimes|required|exists:kategori,id_kategori',
            'judul'         => 'sometimes|required|string|max:255',
            'penulis'       => 'sometimes|required|string|max:255',
            'jenis'         => 'sometimes|required|in:ebook,fisik',
            'deskripsi'     => 'nullable|string',
            'stok'          => 'nullable|integer|min:0',
            'gambar_sampul' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar_sampul')) {
            Buku::hapusSampul($buku->gambar_sampul);
            $validated['gambar_sampul'] = Buku::simpanSampul($request->file('gambar_sampul'));
        }

        $buku->update($validated);

        return (new BukuResource($buku->load('kategori')))
            ->additional(['success' => true, 'message' => 'Buku berhasil diperbarui.']);
    }

    public function destroy(Buku $buku)
    {
        // Business rule: buku yang punya riwayat peminjaman tidak boleh dihapus
        if (Peminjaman::where('id_buku', $buku->id_buku)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.',
            ], 422);
        }

        Buku::hapusSampul($buku->gambar_sampul);
        $buku->delete();

        return response()->noContent();
    }
}
