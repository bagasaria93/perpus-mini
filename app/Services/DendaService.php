<?php

namespace App\Services;

use App\Models\Denda;
use Illuminate\Pagination\LengthAwarePaginator;

class DendaService extends BaseService
{
    protected function getModel(): string
    {
        return Denda::class;
    }

    public function tandaiLunas(int $dendaId): Denda
    {
        $denda = Denda::findOrFail($dendaId);
        $denda->update(['status' => 'lunas']);
        return $denda->fresh();
    }

    /**
     * @param string $status  'belum_lunas' | 'lunas' | 'semua'
     */
    public function getDenda(int $perPage = 10, string $cari = '', string $status = 'belum_lunas'): LengthAwarePaginator
    {
        $query = Denda::with(['peminjaman.anggota', 'peminjaman.buku']);

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        if ($cari) {
            $query->where(function ($outer) use ($cari) {
                $outer->whereHas('peminjaman.anggota', function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('kode', 'like', "%{$cari}%");
                })->orWhereHas('peminjaman.buku', function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('kode', 'like', "%{$cari}%");
                });
            });
        }

        return $query->orderByDesc('created_at')->paginate($perPage)->withQueryString();
    }
}
