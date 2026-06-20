# Tabel dan Properti Database — PerpusMini

Database: perpus-mini
Total tabel aplikasi: 5

---

## 1. Tabel users

Menyimpan data akun petugas yang dapat login ke sistem.

| Nama Properti | Tipe Data        | Keterangan                          |
|---------------|------------------|-------------------------------------|
| id            | bigint unsigned  | Primary key, auto increment         |
| name          | varchar(255)     | Nama lengkap petugas                |
| username      | varchar(255)     | Username login, unik                |
| password      | varchar(255)     | Password terenkripsi (bcrypt)       |
| role          | varchar(255)     | Peran pengguna, default: petugas    |
| created_at    | timestamp        | Waktu data dibuat                   |
| updated_at    | timestamp        | Waktu data terakhir diperbarui      |
| deleted_at    | timestamp        | Soft delete (null = belum dihapus)  |

---

## 2. Tabel buku

Menyimpan data koleksi buku yang tersedia di perpustakaan.

| Nama Properti | Tipe Data        | Keterangan                          |
|---------------|------------------|-------------------------------------|
| id            | bigint unsigned  | Primary key, auto increment         |
| kode          | varchar(255)     | Kode unik buku, unik                |
| judul         | varchar(255)     | Judul buku                          |
| pengarang     | varchar(255)     | Nama pengarang buku                 |
| stok          | int unsigned     | Jumlah stok buku tersedia           |
| created_at    | timestamp        | Waktu data dibuat                   |
| updated_at    | timestamp        | Waktu data terakhir diperbarui      |
| deleted_at    | timestamp        | Soft delete (null = belum dihapus)  |

---

## 3. Tabel anggota

Menyimpan data anggota perpustakaan yang dapat meminjam buku.

| Nama Properti | Tipe Data        | Keterangan                          |
|---------------|------------------|-------------------------------------|
| id            | bigint unsigned  | Primary key, auto increment         |
| kode          | varchar(255)     | Kode unik anggota, unik             |
| nama          | varchar(255)     | Nama lengkap anggota                |
| telepon       | varchar(255)     | Nomor telepon anggota (opsional)    |
| created_at    | timestamp        | Waktu data dibuat                   |
| updated_at    | timestamp        | Waktu data terakhir diperbarui      |
| deleted_at    | timestamp        | Soft delete (null = belum dihapus)  |

---

## 4. Tabel peminjaman

Menyimpan data transaksi peminjaman buku oleh anggota.

| Nama Properti       | Tipe Data        | Keterangan                                      |
|---------------------|------------------|-------------------------------------------------|
| id                  | bigint unsigned  | Primary key, auto increment                     |
| anggota_id          | bigint unsigned  | Foreign key ke tabel anggota                    |
| buku_id             | bigint unsigned  | Foreign key ke tabel buku                       |
| tgl_pinjam          | date             | Tanggal buku dipinjam                           |
| tgl_kembali_rencana | date             | Tanggal rencana pengembalian (pinjam + 7 hari)  |
| tgl_kembali_aktual  | date             | Tanggal aktual pengembalian (null = belum)      |
| status              | enum             | Status peminjaman: dipinjam / dikembalikan      |
| created_at          | timestamp        | Waktu data dibuat                               |
| updated_at          | timestamp        | Waktu data terakhir diperbarui                  |

---

## 5. Tabel denda

Menyimpan data denda keterlambatan pengembalian buku.

| Nama Properti  | Tipe Data        | Keterangan                                      |
|----------------|------------------|-------------------------------------------------|
| id             | bigint unsigned  | Primary key, auto increment                     |
| peminjaman_id  | bigint unsigned  | Foreign key ke tabel peminjaman                 |
| jumlah         | int unsigned     | Total denda dalam rupiah                        |
| status         | enum             | Status pembayaran: belum_lunas / lunas          |
| created_at     | timestamp        | Waktu data dibuat                               |
| updated_at     | timestamp        | Waktu data terakhir diperbarui                  |

---

## Relasi Antar Tabel

- anggota 1 --< peminjaman: satu anggota dapat memiliki banyak peminjaman
- buku 1 --< peminjaman: satu buku dapat muncul di banyak peminjaman
- peminjaman 1 -- 0..1 denda: satu peminjaman memiliki paling banyak satu denda (hanya jika terlambat)
