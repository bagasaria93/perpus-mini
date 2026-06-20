<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $dataBuku = [
            ['kode' => 'BK001', 'judul' => 'Laskar Pelangi', 'pengarang' => 'Andrea Hirata', 'stok' => 3],
            ['kode' => 'BK002', 'judul' => 'Sang Pemimpi', 'pengarang' => 'Andrea Hirata', 'stok' => 2],
            ['kode' => 'BK003', 'judul' => 'Edensor', 'pengarang' => 'Andrea Hirata', 'stok' => 2],
            ['kode' => 'BK004', 'judul' => 'Maryamah Karpov', 'pengarang' => 'Andrea Hirata', 'stok' => 2],
            ['kode' => 'BK005', 'judul' => 'Bumi Manusia', 'pengarang' => 'Pramoedya Ananta Toer', 'stok' => 2],
            ['kode' => 'BK006', 'judul' => 'Anak Semua Bangsa', 'pengarang' => 'Pramoedya Ananta Toer', 'stok' => 2],
            ['kode' => 'BK007', 'judul' => 'Jejak Langkah', 'pengarang' => 'Pramoedya Ananta Toer', 'stok' => 2],
            ['kode' => 'BK008', 'judul' => 'Rumah Kaca', 'pengarang' => 'Pramoedya Ananta Toer', 'stok' => 2],
            ['kode' => 'BK009', 'judul' => 'Perahu Kertas', 'pengarang' => 'Dee Lestari', 'stok' => 3],
            ['kode' => 'BK010', 'judul' => 'Supernova: Kesatria, Putri, dan Bintang Jatuh', 'pengarang' => 'Dee Lestari', 'stok' => 2],
            ['kode' => 'BK011', 'judul' => 'Negeri 5 Menara', 'pengarang' => 'Ahmad Fuadi', 'stok' => 3],
            ['kode' => 'BK012', 'judul' => 'Ranah 3 Warna', 'pengarang' => 'Ahmad Fuadi', 'stok' => 2],
            ['kode' => 'BK013', 'judul' => 'Pulang', 'pengarang' => 'Tere Liye', 'stok' => 3],
            ['kode' => 'BK014', 'judul' => 'Rembulan Tenggelam di Wajahmu', 'pengarang' => 'Tere Liye', 'stok' => 2],
            ['kode' => 'BK015', 'judul' => 'Hujan', 'pengarang' => 'Tere Liye', 'stok' => 3],
            ['kode' => 'BK016', 'judul' => 'Bumi', 'pengarang' => 'Tere Liye', 'stok' => 2],
            ['kode' => 'BK017', 'judul' => 'Ronggeng Dukuh Paruk', 'pengarang' => 'Ahmad Tohari', 'stok' => 2],
            ['kode' => 'BK018', 'judul' => 'Dilan 1990', 'pengarang' => 'Pidi Baiq', 'stok' => 4],
            ['kode' => 'BK019', 'judul' => 'Dilan 1991', 'pengarang' => 'Pidi Baiq', 'stok' => 3],
            ['kode' => 'BK020', 'judul' => 'Ayah', 'pengarang' => 'Andrea Hirata', 'stok' => 2],
        ];

        foreach ($dataBuku as $buku) {
            Buku::create($buku);
        }
    }
}
