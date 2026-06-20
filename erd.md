# ERD — PerpusMini

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar username UK
        varchar password
        varchar role
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    buku {
        bigint id PK
        varchar kode UK
        varchar judul
        varchar pengarang
        int stok
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    anggota {
        bigint id PK
        varchar kode UK
        varchar nama
        varchar telepon
        timestamp created_at
        timestamp updated_at
        timestamp deleted_at
    }

    peminjaman {
        bigint id PK
        bigint anggota_id FK
        bigint buku_id FK
        date tgl_pinjam
        date tgl_kembali_rencana
        date tgl_kembali_aktual
        enum status
        timestamp created_at
        timestamp updated_at
    }

    denda {
        bigint id PK
        bigint peminjaman_id FK
        int jumlah
        enum status
        timestamp created_at
        timestamp updated_at
    }

    anggota ||--o{ peminjaman : "memiliki"
    buku    ||--o{ peminjaman : "dipinjam pada"
    peminjaman ||--o| denda   : "menghasilkan"
```

---

### Keterangan Relasi

- **anggota — peminjaman** : Satu anggota dapat memiliki banyak peminjaman
- **buku — peminjaman** : Satu buku dapat dipinjam berkali-kali (oleh anggota berbeda)
- **peminjaman — denda** : Satu peminjaman menghasilkan paling banyak satu denda (hanya jika terlambat)
- **users** : Tabel berdiri sendiri, tidak berelasi dengan tabel lain (hanya untuk autentikasi petugas)
