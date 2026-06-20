<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use App\Services\BukuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function __construct(private BukuService $bukuService) {}

    public function index(Request $request): View
    {
        $perPage  = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari     = (string) $request->get('cari', '');
        $bukuList = $this->bukuService->paginasi($perPage, $cari);

        return view('petugas.buku.index', compact('bukuList', 'perPage', 'cari'));
    }

    public function simpan(StoreBukuRequest $request): RedirectResponse
    {
        try {
            $this->bukuService->simpan($request->validated());
            return redirect()->route('petugas.buku.index')->with('sukses', 'Buku berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.buku.index')->with('gagal', $e->getMessage());
        }
    }

    public function update(UpdateBukuRequest $request, int $id): RedirectResponse
    {
        try {
            $this->bukuService->update($id, $request->validated());
            return redirect()->route('petugas.buku.index')->with('sukses', 'Buku berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.buku.index')->with('gagal', $e->getMessage());
        }
    }

    public function hapus(int $id): RedirectResponse
    {
        try {
            $this->bukuService->hapus($id);
            return redirect()->route('petugas.buku.index')->with('sukses', 'Buku berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.buku.index')->with('gagal', $e->getMessage());
        }
    }
}
