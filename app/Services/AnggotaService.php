<?php

namespace App\Services;

use App\Models\Anggota;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AnggotaService extends BaseService
{
    protected function getModel(): string
    {
        return Anggota::class;
    }

    public function generateKode(): string
    {
        $terakhir = Anggota::withTrashed()->orderBy('id', 'desc')->first();
        if (!$terakhir) {
            return 'PM-001';
        }

        $nomorTerakhir = (int) substr($terakhir->kode, 3);
        return 'PM-' . str_pad($nomorTerakhir + 1, 3, '0', STR_PAD_LEFT);
    }

    public function paginasi(int $perPage = 10, string $cari = ''): LengthAwarePaginator
    {
        $query = Anggota::query();

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%{$cari}%")
                  ->orWhere('kode', 'like', "%{$cari}%")
                  ->orWhere('telepon', 'like', "%{$cari}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function simpan(array $data): Anggota
    {
        return DB::transaction(function () use ($data) {
            $data['kode'] = $this->generateKode();
            return Anggota::create($data);
        });
    }

    public function update(int $id, array $data): Anggota
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update($data);
        return $anggota->fresh();
    }

    public function hapus(int $id): bool
    {
        $anggota = Anggota::findOrFail($id);

        $masihMeminjam = $anggota->peminjaman()->where('status', 'dipinjam')->exists();
        if ($masihMeminjam) {
            throw new Exception('Anggota tidak dapat dihapus karena masih memiliki peminjaman aktif.');
        }

        return $anggota->delete();
    }
}
