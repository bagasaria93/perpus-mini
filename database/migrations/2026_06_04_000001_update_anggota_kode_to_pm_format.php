<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ambil semua anggota (termasuk soft-deleted) urut by id
        $anggotaList = DB::table('anggota')->orderBy('id')->get();

        foreach ($anggotaList as $i => $anggota) {
            $kode = 'PM-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            DB::table('anggota')->where('id', $anggota->id)->update(['kode' => $kode]);
        }
    }

    public function down(): void
    {
        // Kembalikan ke format lama berdasarkan urutan id
        // (format asli tidak bisa dikembalikan 100%, gunakan ANG-XXX sebagai fallback)
        $anggotaList = DB::table('anggota')->orderBy('id')->get();

        foreach ($anggotaList as $i => $anggota) {
            $kode = 'ANG' . str_pad($i + 1, 3, '0', STR_PAD_LEFT);
            DB::table('anggota')->where('id', $anggota->id)->update(['kode' => $kode]);
        }
    }
};
