<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnggotaRequest;
use App\Http\Requests\UpdateAnggotaRequest;
use App\Services\AnggotaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function __construct(private AnggotaService $anggotaService) {}

    public function index(Request $request): View
    {
        $perPage     = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari        = (string) $request->get('cari', '');
        $anggotaList = $this->anggotaService->paginasi($perPage, $cari);

        return view('petugas.anggota.index', compact('anggotaList', 'perPage', 'cari'));
    }

    public function simpan(StoreAnggotaRequest $request): RedirectResponse
    {
        try {
            $this->anggotaService->simpan($request->validated());
            return redirect()->route('petugas.anggota.index')->with('sukses', 'Anggota berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.anggota.index')->with('gagal', $e->getMessage());
        }
    }

    public function update(UpdateAnggotaRequest $request, int $id): RedirectResponse
    {
        try {
            $this->anggotaService->update($id, $request->validated());
            return redirect()->route('petugas.anggota.index')->with('sukses', 'Anggota berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.anggota.index')->with('gagal', $e->getMessage());
        }
    }

    public function hapus(int $id): RedirectResponse
    {
        try {
            $this->anggotaService->hapus($id);
            return redirect()->route('petugas.anggota.index')->with('sukses', 'Anggota berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.anggota.index')->with('gagal', $e->getMessage());
        }
    }
}
