# Flowchart PerpusMini

```mermaid
flowchart TD
    A([MULAI]) --> B[Buka Aplikasi]
    B --> C[Halaman Login]
    C --> D[Input Username dan Password]
    D --> E{Kredensial Valid?}
    E -->|Tidak| F[Tampil Pesan Error]
    F --> D
    E -->|Ya| G[Dashboard]
    G --> H{Pilih Menu}

    H -->|Manajemen Buku| I[Tampil Daftar Buku]
    I --> I1{Pilih Aksi}
    I1 -->|Tambah| I2[Input Judul - Pengarang - Stok]
    I2 --> I3[Simpan Buku ke Database]
    I3 --> I
    I1 -->|Hapus| I4{Konfirmasi Hapus?}
    I4 -->|Tidak| I
    I4 -->|Ya| I5[Hapus Buku dari Database]
    I5 --> I
    I1 -->|Kembali ke Menu| H

    H -->|Manajemen Anggota| J[Tampil Daftar Anggota]
    J --> J1{Pilih Aksi}
    J1 -->|Tambah| J2[Input Nama dan Telepon]
    J2 --> J3[Generate Kode dan Simpan ke Database]
    J3 --> J
    J1 -->|Hapus| J4{Konfirmasi Hapus?}
    J4 -->|Tidak| J
    J4 -->|Ya| J5[Hapus Anggota dari Database]
    J5 --> J
    J1 -->|Kembali ke Menu| H

    H -->|Pinjam Buku| K[Pilih Anggota dan Pilih Buku]
    K --> K1{Ada denda belum lunas?}
    K1 -->|Ya| K2[Proses Ditolak - Tampil Pesan Error]
    K2 --> H
    K1 -->|Tidak| K3{Stok buku tersedia?}
    K3 -->|Tidak| K4[Proses Ditolak - Tampil Pesan Error]
    K4 --> H
    K3 -->|Ya| K5[Kurangi Stok Buku]
    K5 --> K6[Buat Record Peminjaman]
    K6 --> K7[Status dipinjam - Tgl kembali ditambah 7 hari]
    K7 --> H

    H -->|Kembalikan Buku| L[Tampil Daftar Peminjaman Aktif]
    L --> L1[Pilih Peminjaman dan Klik Kembalikan]
    L1 --> L2{Melewati tgl kembali rencana?}
    L2 -->|Tidak| L3[Dialog Tidak Ada Denda]
    L2 -->|Ya| L4[Dialog Denda Akan Dihitung Otomatis]
    L3 --> L5{Konfirmasi Kembalikan?}
    L4 --> L5
    L5 -->|Tidak| L
    L5 -->|Ya| L6[Update Status Dikembalikan]
    L6 --> L7[Catat Tanggal Kembali Aktual]
    L7 --> L8[Tambah Stok Buku]
    L8 --> L9{Terlambat?}
    L9 -->|Tidak| H
    L9 -->|Ya| L10[Hitung Denda Jumlah Hari dikali Rp1000]
    L10 --> L11[Buat Record Denda Status Belum Lunas]
    L11 --> H

    H -->|Kelola Denda| M[Tampil Daftar Denda Belum Lunas]
    M --> M1[Pilih Denda dan Klik Tandai Lunas]
    M1 --> M2{Konfirmasi Lunas?}
    M2 -->|Tidak| M
    M2 -->|Ya| M3[Update Status Denda Menjadi Lunas]
    M3 --> H

    H -->|Rekap Peminjaman| N[Tampil Halaman Rekap]
    N --> N1{Filter tanggal diisi?}
    N1 -->|Ya| N2[Query Data Sesuai Rentang Tanggal]
    N1 -->|Tidak| N3[Tampil Semua Data]
    N2 --> N4[Tampil Tabel Rekap]
    N3 --> N4
    N4 --> N5{Export CSV?}
    N5 -->|Ya| N6[Download File CSV]
    N6 --> H
    N5 -->|Tidak| H

    H -->|Logout| O[Hapus Session Login]
    O --> P([SELESAI])
```

---

### Catatan

- **Masa pinjam:** 7 hari kalender dari tanggal pinjam
- **Denda:** Rp 1.000 per hari keterlambatan, dihitung otomatis saat pengembalian
- **Blokir pinjam:** Anggota tidak dapat meminjam jika masih memiliki denda belum lunas
- **Stok buku:** Berkurang 1 saat dipinjam, bertambah 1 saat dikembalikan
