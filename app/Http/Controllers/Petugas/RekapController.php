<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function index(Request $request): View
    {
        $perPage   = in_array((int) $request->get('per_page'), [10, 25, 50, 100]) ? (int) $request->get('per_page') : 10;
        $cari      = (string) $request->get('cari', '');
        $rekapList = $this->buildQuery($request, $cari)->orderByDesc('tgl_pinjam')->paginate($perPage)->withQueryString();

        return view('petugas.rekap.index', compact('rekapList', 'perPage', 'cari'));
    }

    public function exportCsv(Request $request): Response
    {
        $namaFile = 'rekap_peminjaman_' . now()->format('Ymd_His') . '.csv';

        ob_start();
        $fp = fopen('php://output', 'w');
        fputcsv($fp, ['No', 'Kode Anggota', 'Nama Anggota', 'Kode Buku', 'Judul Buku', 'Tgl Pinjam', 'Tgl Rencana Kembali', 'Tgl Kembali Aktual', 'Status', 'Denda']);

        $nomor = 1;
        $this->buildQuery($request)->orderByDesc('tgl_pinjam')->chunk(200, function ($items) use ($fp, &$nomor) {
            foreach ($items as $item) {
                fputcsv($fp, [
                    $nomor++,
                    $item->anggota->kode,
                    $item->anggota->nama,
                    $item->buku->kode,
                    $item->buku->judul,
                    $item->tgl_pinjam->format('d/m/Y'),
                    $item->tgl_kembali_rencana->format('d/m/Y'),
                    $item->tgl_kembali_aktual ? $item->tgl_kembali_aktual->format('d/m/Y') : '-',
                    $item->status,
                    $item->denda ? $item->denda->jumlah : 0,
                ]);
            }
        });

        fclose($fp);
        $konten = ob_get_clean();

        return response($konten, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ]);
    }

    private function buildQuery(Request $request, string $cari = ''): Builder
    {
        $query = Peminjaman::with(['anggota', 'buku', 'denda']);

        if ($request->filled('dari')) {
            $query->whereDate('tgl_pinjam', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->whereDate('tgl_pinjam', '<=', $request->sampai);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->whereHas('anggota', fn($a) => $a->where('nama', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"))
                  ->orWhereHas('buku', fn($b) => $b->where('judul', 'like', "%{$cari}%")->orWhere('kode', 'like', "%{$cari}%"));
            });
        }

        return $query;
    }
}
