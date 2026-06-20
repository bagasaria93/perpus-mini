<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PeminjamanController extends Controller
{
    public function __construct(private PeminjamanService $peminjamanService) {}

    public function index(Request $request): View
    {
        $perPage     = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari        = (string) $request->get('cari', '');
        $anggotaList = Anggota::select('id', 'kode', 'nama')->orderBy('nama')->get();
        $bukuList    = Buku::select('id', 'kode', 'judul', 'stok')->where('stok', '>', 0)->orderBy('judul')->get();

        $query = Peminjaman::with(['anggota', 'buku'])->where('status', 'dipinjam');
        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->whereHas('anggota', fn($a) => $a->where('nama', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"))
                  ->orWhereHas('buku', fn($b) => $b->where('judul', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"));
            });
        }
        $peminjamanAktif = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        $maksPinjaman = PeminjamanService::MAKS_PINJAMAN;

        return view('petugas.peminjaman.index', compact('anggotaList', 'bukuList', 'peminjamanAktif', 'perPage', 'cari', 'maksPinjaman'));
    }

    public function prosesPinjam(Request $request): RedirectResponse
    {
        $request->validate([
            'anggota_id' => 'required|exists:anggota,id',
            'buku_id'    => 'required|exists:buku,id',
        ]);

        try {
            $this->peminjamanService->prosesPinjam((int) $request->anggota_id, (int) $request->buku_id);
            return redirect()->route('petugas.peminjaman.index')->with('sukses', 'Peminjaman berhasil dicatat.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.peminjaman.index')->with('gagal', $e->getMessage());
        }
    }

    public function tampilkanKembali(Request $request): View
    {
        $perPage = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari    = (string) $request->get('cari', '');

        $query = Peminjaman::with(['anggota', 'buku'])->where('status', 'dipinjam');
        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->whereHas('anggota', fn($a) => $a->where('nama', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"))
                  ->orWhereHas('buku', fn($b) => $b->where('judul', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"));
            });
        }
        $peminjamanAktif = $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();

        return view('petugas.kembali.index', compact('peminjamanAktif', 'perPage', 'cari'));
    }

    public function prosesKembali(Request $request): RedirectResponse
    {
        $request->validate(['peminjaman_id' => 'required|exists:peminjaman,id']);

        try {
            $peminjaman = $this->peminjamanService->prosesKembali((int) $request->peminjaman_id);
            $pesan = 'Buku berhasil dikembalikan.';
            if ($peminjaman->denda) {
                $pesan .= ' Denda sebesar Rp ' . number_format($peminjaman->denda->jumlah, 0, ',', '.') . ' telah dicatat.';
            }
            return redirect()->route('petugas.kembali.index')->with('sukses', $pesan);
        } catch (\Exception $e) {
            return redirect()->route('petugas.kembali.index')->with('gagal', $e->getMessage());
        }
    }
}
