<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Services\DendaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DendaController extends Controller
{
    public function __construct(private DendaService $dendaService) {}

    public function index(Request $request): View
    {
        $perPage = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari    = (string) $request->get('cari', '');
        $status  = in_array($request->get('status'), ['belum_lunas', 'lunas', 'semua'])
                     ? $request->get('status')
                     : 'belum_lunas';

        $dendaList = $this->dendaService->getDenda($perPage, $cari, $status);

        return view('petugas.denda.index', compact('dendaList', 'perPage', 'cari', 'status'));
    }

    public function tandaiLunas(int $id): RedirectResponse
    {
        try {
            $this->dendaService->tandaiLunas($id);
            return redirect()->route('petugas.denda.index')->with('sukses', 'Denda berhasil ditandai lunas.');
        } catch (\Exception $e) {
            return redirect()->route('petugas.denda.index')->with('gagal', $e->getMessage());
        }
    }
}
