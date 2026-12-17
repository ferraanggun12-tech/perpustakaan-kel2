<div class="laporan-card">
    <div class="kop">
        <h2>Perpustakaan Digital SIBINER</h2>
        <h3>{{ $judul }}</h3>
        <p>{{ $periode }}</p>
        <p>Dicetak: {{ now()->translatedFormat('d M Y H:i') }} oleh {{ Auth::user()->nama }}</p>
    </div>

    @isset($ringkasan)
        <div class="ringkasan">
            @foreach ($ringkasan as $label => $nilai)
                <div class="ringkasan-item">
                    <strong>{{ $nilai }}</strong>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>
    @endisset

    <div class="aksi-laporan no-print">
        <button type="button" onclick="window.print()">Cetak</button>
        <a class="btn-unduh" href="{{ $unduh }}">Download XLSX</a>
        <span>Menampilkan {{ $baris->count() }} dari {{ $baris->total() }} data.</span>
    </div>

    <table>
        <tr>
            <th>No</th>
            @foreach ($kolom as $k)
                <th>{{ $k }}</th>
            @endforeach
            @isset($ids)
                <th class="no-print">Aksi</th>
            @endisset
        </tr>
        @forelse ($baris as $i => $b)
            <tr>
                <td>{{ $baris->firstItem() + $loop->index }}</td>
                @foreach ($b as $sel)
                    <td>{{ $sel === null || $sel === '' ? '-' : $sel }}</td>
                @endforeach
                @isset($ids)
                    <td class="no-print">
                        <form action="{{ route($hapusRute, $ids[$i]) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus catatan ini?')">Hapus</button>
                        </form>
                    </td>
                @endisset
            </tr>
        @empty
            <tr><td colspan="{{ count($kolom) + 2 }}">Tidak ada data untuk filter ini.</td></tr>
        @endforelse
    </table>

    <div class="no-print">
        {{ $baris->links() }}
    </div>
</div>
