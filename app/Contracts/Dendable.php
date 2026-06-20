<?php

namespace App\Contracts;

use App\Models\Peminjaman;

interface Dendable
{
    public function hitungDenda(Peminjaman $peminjaman): int;
    public function apakahKenaDenda(Peminjaman $peminjaman): bool;
}
