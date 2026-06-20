<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $dataAnggota = [
            ['kode' => 'PM-001', 'nama' => 'Zaenal Alfian',                       'telepon' => '082174635019'],
            ['kode' => 'PM-002', 'nama' => 'Muhammad Faisal',                     'telepon' => '085690347821'],
            ['kode' => 'PM-003', 'nama' => 'Fabianto Wahyu Kuncoro Jakti',        'telepon' => '081239475016'],
            ['kode' => 'PM-004', 'nama' => 'Firmadi Biastiko',                    'telepon' => '087740239185'],
            ['kode' => 'PM-005', 'nama' => 'Dody Solih Setiawan',                 'telepon' => '089563174082'],
            ['kode' => 'PM-006', 'nama' => 'Irfan Akbari Habibi',                 'telepon' => '085210473986'],
            ['kode' => 'PM-007', 'nama' => 'Muhammad Irsyad',                     'telepon' => '083159204673'],
            ['kode' => 'PM-008', 'nama' => 'Bandrio Taruna Sati',                 'telepon' => '081763490258'],
            ['kode' => 'PM-009', 'nama' => 'Hilda Aini Syifa',                    'telepon' => '088140275693'],
            ['kode' => 'PM-010', 'nama' => 'Beta Trisatya Herlambang',            'telepon' => '085873014962'],
            ['kode' => 'PM-011', 'nama' => 'Dixon Dhargono',                      'telepon' => '082349167053'],
            ['kode' => 'PM-012', 'nama' => 'M. Iqbal Reza Elyasa',               'telepon' => '081458230197'],
            ['kode' => 'PM-013', 'nama' => 'Noerachman Adi Pratama',              'telepon' => '089720348156'],
            ['kode' => 'PM-014', 'nama' => 'Fricylia Rusdiana Putri',             'telepon' => '087861943027'],
            ['kode' => 'PM-015', 'nama' => 'Virna Miftahuljannah',                'telepon' => '085174206983'],
            ['kode' => 'PM-016', 'nama' => 'Warto',                               'telepon' => '083801937465'],
            ['kode' => 'PM-017', 'nama' => 'Bagas Aria Sativa',                   'telepon' => '081957483016'],
            ['kode' => 'PM-018', 'nama' => 'Daffa Valdisyah',                     'telepon' => '085326471908'],
            ['kode' => 'PM-019', 'nama' => 'Mochamad Darmawan Hardjakusumah',     'telepon' => '088740195362'],
        ];

        foreach ($dataAnggota as $anggota) {
            Anggota::create($anggota);
        }
    }
}
