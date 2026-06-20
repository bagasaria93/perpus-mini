<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Denda;
use App\Models\Peminjaman;
use App\Models\User;
use App\Services\PeminjamanService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    private PeminjamanService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PeminjamanService();
    }

    private function buatAnggota(array $extra = []): Anggota
    {
        return Anggota::create(array_merge([
            'kode'    => 'PM-001',
            'nama'    => 'Test Anggota',
            'telepon' => '08123456789',
        ], $extra));
    }

    private function buatBuku(int $stok = 3): Buku
    {
        return Buku::create([
            'kode'      => 'BK001',
            'judul'     => 'Buku Test',
            'pengarang' => 'Penulis Test',
            'stok'      => $stok,
        ]);
    }

    public function test_proses_pinjam_berhasil_kurangi_stok(): void
    {
        $anggota = $this->buatAnggota();
        $buku    = $this->buatBuku(3);

        $this->service->prosesPinjam($anggota->id, $buku->id);

        $this->assertEquals(2, $buku->fresh()->stok);
        $this->assertDatabaseHas('peminjaman', [
            'anggota_id' => $anggota->id,
            'buku_id'    => $buku->id,
            'status'     => 'dipinjam',
        ]);
    }

    public function test_pinjam_gagal_jika_stok_habis(): void
    {
        $anggota = $this->buatAnggota();
        $buku    = $this->buatBuku(0);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Stok buku tidak tersedia.');

        $this->service->prosesPinjam($anggota->id, $buku->id);
    }

    public function test_pinjam_gagal_jika_ada_denda_belum_lunas(): void
    {
        $anggota    = $this->buatAnggota();
        $buku       = $this->buatBuku(2);
        $peminjaman = Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today()->subDays(10),
            'tgl_kembali_rencana' => Carbon::today()->subDays(3),
            'status'              => 'dipinjam',
        ]);
        Denda::create([
            'peminjaman_id' => $peminjaman->id,
            'jumlah'        => 3000,
            'status'        => 'belum_lunas',
        ]);

        $buku2 = Buku::create(['kode' => 'BK002', 'judul' => 'Buku 2', 'pengarang' => 'Penulis', 'stok' => 2]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('masih memiliki denda');

        $this->service->prosesPinjam($anggota->id, $buku2->id);
    }

    public function test_proses_kembali_tepat_waktu_tidak_kena_denda(): void
    {
        $anggota    = $this->buatAnggota();
        $buku       = $this->buatBuku(1);
        $peminjaman = Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today()->subDays(3),
            'tgl_kembali_rencana' => Carbon::today()->addDays(4),
            'status'              => 'dipinjam',
        ]);

        $hasil = $this->service->prosesKembali($peminjaman->id);

        $this->assertEquals('dikembalikan', $hasil->status);
        $this->assertEquals(2, $buku->fresh()->stok); // stok kembali
        $this->assertNull($hasil->denda);
    }

    public function test_proses_kembali_terlambat_menghasilkan_denda(): void
    {
        config(['app.denda_per_hari' => 1000]);

        $anggota    = $this->buatAnggota();
        $buku       = $this->buatBuku(1);
        $peminjaman = Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today()->subDays(10),
            'tgl_kembali_rencana' => Carbon::today()->subDays(3), // terlambat 3 hari
            'status'              => 'dipinjam',
        ]);

        $hasil = $this->service->prosesKembali($peminjaman->id);

        $this->assertNotNull($hasil->denda);
        $this->assertEquals(3000, $hasil->denda->jumlah);
        $this->assertEquals('belum_lunas', $hasil->denda->status);
    }

    public function test_kembali_gagal_jika_sudah_dikembalikan(): void
    {
        $anggota    = $this->buatAnggota();
        $buku       = $this->buatBuku(1);
        $peminjaman = Peminjaman::create([
            'anggota_id'          => $anggota->id,
            'buku_id'             => $buku->id,
            'tgl_pinjam'          => Carbon::today()->subDays(5),
            'tgl_kembali_rencana' => Carbon::today()->addDays(2),
            'tgl_kembali_aktual'  => Carbon::today()->subDays(1),
            'status'              => 'dikembalikan',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('sudah dikembalikan');

        $this->service->prosesKembali($peminjaman->id);
    }

    public function test_hitung_denda_sesuai_hari_terlambat(): void
    {
        config(['app.denda_per_hari' => 1000]);

        $peminjaman = new Peminjaman([
            'tgl_kembali_rencana' => Carbon::parse('2026-06-01'),
            'tgl_kembali_aktual'  => Carbon::parse('2026-06-05'), // 4 hari terlambat
        ]);

        $this->assertEquals(4000, $this->service->hitungDenda($peminjaman));
    }

    public function test_hitung_denda_nol_jika_tepat_waktu(): void
    {
        $peminjaman = new Peminjaman([
            'tgl_kembali_rencana' => Carbon::parse('2026-06-05'),
            'tgl_kembali_aktual'  => Carbon::parse('2026-06-05'),
        ]);

        $this->assertEquals(0, $this->service->hitungDenda($peminjaman));
    }

    public function test_login_tersedia(): void
    {
        $petugas = User::create([
            'name'     => 'Petugas',
            'username' => 'petugas',
            'password' => bcrypt('password123'),
            'role'     => User::ROLE_PETUGAS,
        ]);

        $response = $this->post('/login', [
            'username' => 'petugas',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('petugas.dashboard'));
        $this->assertAuthenticatedAs($petugas);
    }
}
