<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'anggota';

    protected $fillable = [
        'kode',
        'nama',
        'telepon',
    ];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /**
     * Nomor WhatsApp dalam format internasional (62xxx), atau null jika tidak ada.
     */
    public function getNomorWaAttribute(): ?string
    {
        if (!$this->telepon) {
            return null;
        }
        $nomor = preg_replace('/\D/', '', $this->telepon);
        return preg_replace('/^0/', '62', $nomor);
    }
}
