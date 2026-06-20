<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Services\AnggotaService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnggotaTest extends TestCase
{
    use RefreshDatabase;

    private AnggotaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AnggotaService();
    }

    public function test_simpan_anggota_generate_kode_pm_format(): void
    {
        $anggota = $this->service->simpan(['nama' => 'Budi Santoso', 'telepon' => '081234567890']);

        $this->assertStringStartsWith('PM-', $anggota->kode);
        $this->assertEquals('PM-001', $anggota->kode);
    }

    public function test_kode_anggota_bertambah_berurutan(): void
    {
        $a1 = $this->service->simpan(['nama' => 'Anggota 1', 'telepon' => null]);
        $a2 = $this->service->simpan(['nama' => 'Anggota 2', 'telepon' => null]);
        $a3 = $this->service->simpan(['nama' => 'Anggota 3', 'telepon' => null]);

        $this->assertEquals('PM-001', $a1->kode);
        $this->assertEquals('PM-002', $a2->kode);
        $this->assertEquals('PM-003', $a3->kode);
    }

    public function test_hapus_anggota_berhasil_jika_tidak_meminjam(): void
    {
        $anggota = $this->service->simpan(['nama' => 'Anggota Test', 'telepon' => null]);

        $this->service->hapus($anggota->id);

        $this->assertSoftDeleted('anggota', ['id' => $anggota->id]);
    }

    public function test_hapus_anggota_gagal_jika_masih_meminjam(): void
    {
        $anggota = $this->service->simpan(['nama' => 'Anggota Test', 'telepon' => null]);
        $buku    = Buku::create(['kode' => 'BK001', 'judul' => 'Buku', 'pengarang' => 'A', 'stok' => 1]);

        Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today(),
            'tgl_kembali_rencana' => Carbon::today()->addDays(7),
            'status'              => 'dipinjam',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('masih memiliki peminjaman aktif');

        $this->service->hapus($anggota->id);
    }

    public function test_nomor_wa_diformat_dengan_benar(): void
    {
        $anggota = Anggota::make(['telepon' => '081234567890']);

        $this->assertEquals('6281234567890', $anggota->nomor_wa);
    }

    public function test_nomor_wa_null_jika_tidak_ada_telepon(): void
    {
        $anggota = Anggota::make(['telepon' => null]);

        $this->assertNull($anggota->nomor_wa);
    }

    public function test_generate_kode_setelah_soft_delete_lanjut_dari_terakhir(): void
    {
        $a1 = $this->service->simpan(['nama' => 'A1', 'telepon' => null]);
        $a2 = $this->service->simpan(['nama' => 'A2', 'telepon' => null]);
        $this->service->hapus($a2->id); // soft delete PM-002

        // Anggota baru harus PM-003, bukan PM-002
        $a3 = $this->service->simpan(['nama' => 'A3', 'telepon' => null]);
        $this->assertEquals('PM-003', $a3->kode);
    }
}
