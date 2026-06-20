<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'anggota_id',
        'buku_id',
        'tgl_pinjam',
        'tgl_kembali_rencana',
        'tgl_kembali_aktual',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pinjam'          => 'date',
            'tgl_kembali_rencana' => 'date',
            'tgl_kembali_aktual'  => 'date',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class);
    }

    /**
     * Jumlah hari keterlambatan. 0 jika tepat waktu atau belum dikembalikan.
     */
    public function getHariTerlambatAttribute(): int
    {
        $acuan = $this->tgl_kembali_aktual ?? now()->startOfDay();
        if ($acuan->lte($this->tgl_kembali_rencana)) {
            return 0;
        }
        return (int) $this->tgl_kembali_rencana->diffInDays($acuan);
    }

    /**
     * Apakah peminjaman ini sedang/sudah terlambat.
     */
    public function getTerlambatAttribute(): bool
    {
        $acuan = $this->tgl_kembali_aktual ?? now()->startOfDay();
        return $acuan->gt($this->tgl_kembali_rencana);
    }
}
