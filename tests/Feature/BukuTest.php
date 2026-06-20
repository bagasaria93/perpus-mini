<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Services\BukuService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BukuTest extends TestCase
{
    use RefreshDatabase;

    private BukuService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new BukuService();
    }

    public function test_simpan_buku_generate_kode_otomatis(): void
    {
        $buku = $this->service->simpan([
            'judul'     => 'Laravel For Beginners',
            'pengarang' => 'Taylor',
            'stok'      => 5,
        ]);

        $this->assertStringStartsWith('BK', $buku->kode);
        $this->assertDatabaseHas('buku', ['judul' => 'Laravel For Beginners']);
    }

    public function test_kode_buku_bertambah_berurutan(): void
    {
        $buku1 = $this->service->simpan(['judul' => 'Buku A', 'pengarang' => 'A', 'stok' => 1]);
        $buku2 = $this->service->simpan(['judul' => 'Buku B', 'pengarang' => 'B', 'stok' => 1]);

        $this->assertEquals('BK001', $buku1->kode);
        $this->assertEquals('BK002', $buku2->kode);
    }

    public function test_hapus_buku_berhasil_jika_tidak_dipinjam(): void
    {
        $buku = $this->service->simpan(['judul' => 'Buku Test', 'pengarang' => 'A', 'stok' => 2]);

        $this->service->hapus($buku->id);

        $this->assertSoftDeleted('buku', ['id' => $buku->id]);
    }

    public function test_hapus_buku_gagal_jika_sedang_dipinjam(): void
    {
        $buku    = $this->service->simpan(['judul' => 'Buku Test', 'pengarang' => 'A', 'stok' => 2]);
        $anggota = Anggota::create(['kode' => 'PM-001', 'nama' => 'Test', 'telepon' => null]);

        Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today(),
            'tgl_kembali_rencana' => Carbon::today()->addDays(7),
            'status'              => 'dipinjam',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('sedang dipinjam');

        $this->service->hapus($buku->id);
    }

    public function test_stok_tidak_boleh_negatif(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->service->simpan(['judul' => 'Buku Test', 'pengarang' => 'A', 'stok' => -1]);
    }
}
