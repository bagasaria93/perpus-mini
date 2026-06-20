<?php

namespace App\Services;

use App\Contracts\Dendable;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;

class PeminjamanService extends BaseService implements Dendable
{
    protected function getModel(): string
    {
        return Peminjaman::class;
    }

    public function cekDendaBelumLunas(int $anggotaId): bool
    {
        return Peminjaman::where('anggota_id', $anggotaId)
            ->whereHas('denda', fn($q) => $q->where('status', 'belum_lunas'))
            ->exists();
    }

    const MAKS_PINJAMAN = 3;

    public function hitungPinjamanAktif(int $anggotaId): int
    {
        return Peminjaman::where('anggota_id', $anggotaId)
            ->where('status', 'dipinjam')
            ->count();
    }

    public function prosesPinjam(int $anggotaId, int $bukuId): Peminjaman
    {
        return DB::transaction(function () use ($anggotaId, $bukuId) {
            if ($this->cekDendaBelumLunas($anggotaId)) {
                throw new Exception('Anggota masih memiliki denda yang belum lunas.');
            }

            if ($this->hitungPinjamanAktif($anggotaId) >= self::MAKS_PINJAMAN) {
                throw new Exception('Anggota sudah mencapai batas maksimal ' . self::MAKS_PINJAMAN . ' buku dipinjam.');
            }

            $bukuQuery = Buku::query();
            if (DB::getDriverName() !== 'sqlite') {
                $bukuQuery->lockForUpdate();
            }
            $buku = $bukuQuery->findOrFail($bukuId);

            if ($buku->stok <= 0) {
                throw new Exception('Stok buku tidak tersedia.');
            }

            $buku->decrement('stok');

            return Peminjaman::create([
                'anggota_id'          => $anggotaId,
                'buku_id'             => $bukuId,
                'tgl_pinjam'          => Carbon::today(),
                'tgl_kembali_rencana' => Carbon::today()->addDays(7),
                'status'              => 'dipinjam',
            ]);
        });
    }

    public function prosesKembali(int $peminjamanId): Peminjaman
    {
        return DB::transaction(function () use ($peminjamanId) {
            $peminjamanQuery = Peminjaman::query();
            if (DB::getDriverName() !== 'sqlite') {
                $peminjamanQuery->lockForUpdate();
            }
            $peminjaman = $peminjamanQuery->findOrFail($peminjamanId);

            if ($peminjaman->status === 'dikembalikan') {
                throw new Exception('Buku sudah dikembalikan sebelumnya.');
            }

            $peminjaman->update([
                'tgl_kembali_aktual' => Carbon::today(),
                'status'             => 'dikembalikan',
            ]);

            $peminjaman->buku()->withTrashed()->first()->increment('stok');

            $peminjaman = $peminjaman->fresh();

            $jumlahDenda = $this->hitungDenda($peminjaman);

            if ($jumlahDenda > 0) {
                Denda::create([
                    'peminjaman_id' => $peminjaman->id,
                    'jumlah'        => $jumlahDenda,
                    'status'        => 'belum_lunas',
                ]);
            }

            return $peminjaman->fresh();
        });
    }

    public function hitungDenda(Peminjaman $peminjaman): int
    {
        $tglRencana = $peminjaman->tgl_kembali_rencana;
        $tglAktual  = $peminjaman->tgl_kembali_aktual;

        if (!$tglAktual || $tglAktual->lte($tglRencana)) {
            return 0;
        }

        $selisihHari  = $tglRencana->diffInDays($tglAktual);
        $dendaPerHari = (int) config('app.denda_per_hari', 1000);

        return $selisihHari * $dendaPerHari;
    }

    public function apakahKenaDenda(Peminjaman $peminjaman): bool
    {
        return $this->hitungDenda($peminjaman) > 0;
    }
}
