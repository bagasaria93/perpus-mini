# Pseudocode PerpusMini

## Konstanta

DENDA_PER_HARI  = 1000
DURASI_PINJAM   = 7

---

## 1. Autentikasi

FUNGSI login(username, password):
    user = cariUserDiDatabase(username)

    JIKA user tidak ditemukan MAKA:
        KEMBALIKAN error "Kredensial tidak valid"

    JIKA password tidak cocok MAKA:
        KEMBALIKAN error "Kredensial tidak valid"

    SIMPAN session user
    REDIRECT ke halaman Dashboard
AKHIR FUNGSI


FUNGSI logout():
    HAPUS session user
    REDIRECT ke halaman Login
AKHIR FUNGSI

---

## 2. Manajemen Buku

FUNGSI tampilDaftarBuku(perPage, kataCari):
    bukuList = ambilSemuaBuku() dengan paginasi perPage
    TAMPILKAN bukuList
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI tambahBuku(judul, pengarang, stok):
    JIKA stok < 0 MAKA:
        KEMBALIKAN error "Stok tidak valid"

    kode = generateKodeBuku()
    SIMPAN buku baru ke database dengan kode, judul, pengarang, stok
    KEMBALIKAN sukses "Buku berhasil ditambahkan"
AKHIR FUNGSI


FUNGSI hapusBuku(id):
    buku = cariBukuById(id)

    JIKA buku tidak ditemukan MAKA:
        KEMBALIKAN error "Buku tidak ditemukan"

    HAPUS buku dari database
    KEMBALIKAN sukses "Buku berhasil dihapus"
AKHIR FUNGSI

---

## 3. Manajemen Anggota

FUNGSI tampilDaftarAnggota(perPage, kataCari):
    anggotaList = ambilSemuaAnggota() dengan paginasi perPage
    TAMPILKAN anggotaList
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI tambahAnggota(nama, telepon):
    kode = generateKodeAnggota()
    SIMPAN anggota baru ke database dengan kode, nama, telepon
    KEMBALIKAN sukses "Anggota berhasil ditambahkan"
AKHIR FUNGSI


FUNGSI hapusAnggota(id):
    anggota = cariAnggotaById(id)

    JIKA anggota tidak ditemukan MAKA:
        KEMBALIKAN error "Anggota tidak ditemukan"

    HAPUS anggota dari database
    KEMBALIKAN sukses "Anggota berhasil dihapus"
AKHIR FUNGSI

---

## 4. Peminjaman Buku

FUNGSI tampilFormPeminjaman(perPage, kataCari):
    anggotaList     = ambilSemuaAnggota()
    bukuTersedia    = ambilBukuDenganStokLebihDariNol()
    peminjamanAktif = ambilPeminjamanByStatus("dipinjam") dengan paginasi perPage

    TAMPILKAN form pilih anggota dan buku
    TAMPILKAN tabel peminjamanAktif
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI prosesPinjam(anggotaId, bukuId):
    anggota = cariAnggotaById(anggotaId)
    buku    = cariBukuById(bukuId)

    JIKA anggota memiliki denda dengan status "belum_lunas" MAKA:
        KEMBALIKAN error "Anggota masih memiliki denda yang belum lunas"

    JIKA buku.stok <= 0 MAKA:
        KEMBALIKAN error "Stok buku tidak tersedia"

    buku.stok = buku.stok - 1
    SIMPAN perubahan stok buku

    peminjaman.anggota_id          = anggotaId
    peminjaman.buku_id             = bukuId
    peminjaman.tgl_pinjam          = HARI_INI
    peminjaman.tgl_kembali_rencana = HARI_INI + DURASI_PINJAM
    peminjaman.status              = "dipinjam"
    SIMPAN peminjaman ke database

    KEMBALIKAN sukses "Peminjaman berhasil dicatat"
AKHIR FUNGSI

---

## 5. Pengembalian Buku

FUNGSI tampilDaftarPeminjamanAktif(perPage, kataCari):
    peminjamanAktif = ambilPeminjamanByStatus("dipinjam") dengan paginasi perPage
    TAMPILKAN peminjamanAktif
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI prosesKembali(peminjamanId):
    peminjaman = cariPeminjamanById(peminjamanId)

    JIKA peminjaman.status == "dikembalikan" MAKA:
        KEMBALIKAN error "Buku sudah pernah dikembalikan"

    peminjaman.tgl_kembali_aktual = HARI_INI
    peminjaman.status             = "dikembalikan"
    SIMPAN perubahan peminjaman

    peminjaman.buku.stok = peminjaman.buku.stok + 1
    SIMPAN perubahan stok buku

    jumlahDenda = hitungDenda(peminjaman.tgl_kembali_rencana, HARI_INI)

    JIKA jumlahDenda > 0 MAKA:
        denda.peminjaman_id = peminjamanId
        denda.jumlah        = jumlahDenda
        denda.status        = "belum_lunas"
        SIMPAN denda ke database

    KEMBALIKAN sukses "Buku berhasil dikembalikan"
AKHIR FUNGSI


FUNGSI hitungDenda(tglKembaliRencana, tglKembaliAktual):
    JIKA tglKembaliAktual <= tglKembaliRencana MAKA:
        KEMBALIKAN 0

    selisihHari = tglKembaliAktual - tglKembaliRencana
    KEMBALIKAN selisihHari * DENDA_PER_HARI
AKHIR FUNGSI

---

## 6. Kelola Denda

FUNGSI tampilDendaBelumLunas(perPage, kataCari):
    dendaList = ambilDendaByStatus("belum_lunas") dengan paginasi perPage
    TAMPILKAN dendaList
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI tandaiLunas(dendaId):
    denda = cariDendaById(dendaId)

    JIKA denda tidak ditemukan MAKA:
        KEMBALIKAN error "Denda tidak ditemukan"

    denda.status = "lunas"
    SIMPAN perubahan denda

    KEMBALIKAN sukses "Denda berhasil ditandai lunas"
AKHIR FUNGSI

---

## 7. Rekap Peminjaman

FUNGSI tampilRekap(dari, sampai, perPage, kataCari):
    JIKA dari dan sampai diisi MAKA:
        rekapList = ambilPeminjamanByRentangTanggal(dari, sampai) dengan paginasi perPage
    LAINNYA:
        rekapList = ambilSemuaPeminjaman() dengan paginasi perPage

    TAMPILKAN rekapList
    FILTER baris tabel secara langsung berdasarkan kataCari
AKHIR FUNGSI


FUNGSI exportCSV(dari, sampai):
    JIKA dari dan sampai diisi MAKA:
        rekapList = ambilPeminjamanByRentangTanggal(dari, sampai)
    LAINNYA:
        rekapList = ambilSemuaPeminjaman()

    namaFile = "rekap_peminjaman_" + TIMESTAMP + ".csv"

    BUAT file CSV
    TULIS baris header:
        No | Kode Anggota | Nama Anggota | Kode Buku | Judul Buku |
        Tgl Pinjam | Tgl Rencana Kembali | Tgl Kembali Aktual | Status | Denda

    UNTUK SETIAP peminjaman DALAM rekapList:
        TULIS baris data peminjaman ke file CSV
    AKHIR UNTUK

    DOWNLOAD file CSV ke browser
AKHIR FUNGSI
