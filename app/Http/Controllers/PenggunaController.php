<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    private const PERAN = ['superadmin', 'admin', 'petugas', 'pengguna'];

    public function index(Request $request)
    {
        $pengguna = Pengguna::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where(function ($w) use ($s) {
                    $w->where('nama', 'like', "%{$s}%")
                        ->orWhere('email', 'like', "%{$s}%")
                        ->orWhere('nim', 'like', "%{$s}%")
                        ->orWhere('nomor_telepon', 'like', "%{$s}%");
                });
            })
            ->when(in_array($request->peran, self::PERAN, true), fn ($q) => $q->where('peran', $request->peran))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:100',
            'email'      => 'required|email|max:100|unique:pengguna,email',
            'kata_sandi' => 'required|string|min:8|confirmed',
            'peran'      => ['required', Rule::in(self::PERAN)],
            'nim'        => 'nullable|string|max:20',
            'nomor_telepon' => 'nullable|string|max:20',
            'alamat'        => 'nullable|string|max:1000',
        ]);

        $validated['kata_sandi'] = Hash::make($validated['kata_sandi']);

        Pengguna::create($validated);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $validated = $request->validate([
            'nama'       => 'required|string|max:100',
            'email'      => ['required', 'email', 'max:100', Rule::unique('pengguna', 'email')->ignore($pengguna->getKey(), 'id_pengguna')],
            'kata_sandi' => 'nullable|string|min:8|confirmed',
            'peran'      => ['required', Rule::in(self::PERAN)],
            'nim'        => 'nullable|string|max:20',
            'nomor_telepon'  => 'nullable|string|max:20',
            'alamat'         => 'nullable|string|max:1000',
        ]);

        // Business rule: super admin tidak boleh mengubah perannya sendiri
        if ($pengguna->getKey() === auth()->id() && $validated['peran'] !== $pengguna->peran) {
            return back()
                ->withErrors(['peran' => 'Anda tidak dapat mengubah peran akun Anda sendiri.'])
                ->withInput();
        }

        if (empty($validated['kata_sandi'])) {
            unset($validated['kata_sandi']);
        } else {
            $validated['kata_sandi'] = Hash::make($validated['kata_sandi']);
        }

        $pengguna->update($validated);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna)
    {
        // Business rule: tidak boleh menghapus akun sendiri
        if ($pengguna->getKey() === auth()->id()) {
            return redirect()
                ->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        try {
            $pengguna->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('pengguna.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena sudah memiliki riwayat peminjaman.');
        }

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
