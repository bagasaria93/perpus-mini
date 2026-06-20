<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalBuku     = Buku::count();
        $totalAnggota  = Anggota::count();
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $totalDenda    = Denda::where('status', 'belum_lunas')->count();

        return view('petugas.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalDipinjam',
            'totalDenda'
        ));
    }
}
