<?php

namespace App\Services;

use App\Models\Buku;
use Exception;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BukuService extends BaseService
{
    protected function getModel(): string
    {
        return Buku::class;
    }

    public function generateKode(): string
    {
        $terakhir = Buku::withTrashed()->orderBy('id', 'desc')->first();
        if (!$terakhir) {
            return 'BK001';
        }
        $nomorTerakhir = (int) substr($terakhir->kode, 2);
        return 'BK' . str_pad($nomorTerakhir + 1, 3, '0', STR_PAD_LEFT);
    }

    public function pastikanStokValid(int $stok): void
    {
        if ($stok < 0) {
            throw new InvalidArgumentException('Stok tidak boleh negatif.');
        }
    }

    public function paginasi(int $perPage = 10, string $cari = ''): LengthAwarePaginator
    {
        $query = Buku::query();

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('pengarang', 'like', "%{$cari}%")
                  ->orWhere('kode', 'like', "%{$cari}%");
            });
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function simpan(array $data): Buku
    {
        return DB::transaction(function () use ($data) {
            $this->pastikanStokValid((int) $data['stok']);
            $data['kode'] = $this->generateKode();
            return Buku::create($data);
        });
    }

    public function update(int $id, array $data): Buku
    {
        $buku = Buku::findOrFail($id);
        $this->pastikanStokValid((int) $data['stok']);
        $buku->update($data);
        return $buku->fresh();
    }

    public function hapus(int $id): bool
    {
        $buku = Buku::findOrFail($id);

        $sedangDipinjam = $buku->peminjaman()->where('status', 'dipinjam')->exists();
        if ($sedangDipinjam) {
            throw new Exception('Buku tidak dapat dihapus karena sedang dipinjam.');
        }

        return $buku->delete();
    }
}
