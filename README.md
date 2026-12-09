# Persewaan Alat Camping

Aplikasi web persewaan alat camping berbasis Laravel dan PostgreSQL. Penyewa dapat melihat katalog dan mengajukan sewa, sementara admin/petugas mengelola stok, memproses pengajuan, serta mencatat pembayaran, serah terima, dan pengembalian alat.

Project UAS mata kuliah Pengembangan Perangkat Lunak Web (Framework) - Praktikum, Kelompok 6.

## Anggota Kelompok

| Nama Lengkap                      | NIM       | Tanggung Jawab | Master | Transaksi |

| Gressendy Zahwarani               | 434251061 | Pengelolaan repository dan branch, autentikasi, RBAC, seeder akun | M1 Kategori Alat | T1 Pengajuan Sewa |
| Prissilya Naela Margareth Siregar | 434251071 | Layout Blade, halaman Guest, dashboard setiap role | M2 Metode Pembayaran | T2 Pembayaran Sewa |
| Tarisa Nayla Az Zahra             | 434251046 | Pengujian otomatis, README dan ERD, Docker | M3 Perlengkapan | T3 Serah Terima Alat |
| Barby Laorena Vincent Tania       | 434251055 | Laporan dengan Query Builder, review pull request | - | T4 Pengembalian Alat, T5 Perpanjangan Sewa |

## Hak Akses (RBAC)

| Peran             | Keterangan |

| Guest             | Pengunjung yang belum login. Bisa melihat katalog, login, dan registrasi. |
| Admin (Role 1)    | Mengelola data master, memproses pengajuan sewa, mencatat pembayaran, serah terima, dan pengembalian, serta melihat laporan. |
| Penyewa (Role 2)  | Mengajukan sewa, melihat riwayat sewanya sendiri, dan mengajukan perpanjangan. |

### Matriks Hak Akses

`C` = create, `R` = read, `U` = update, `D` = delete, `-` = tidak ada akses.

| Fitur                 | Guest | Penyewa | Admin |

| M1 Kategori Alat      | -     | R       | C R U D |
| M2 Metode Pembayaran  | -     | R       | C R U D |
| M3 Perlengkapan       | R     | R       | C R U D |
| T1 Pengajuan Sewa     | -     | C R     | R U     |
| T2 Pembayaran Sewa    | -     | C R     | C R U   |
| T3 Serah Terima Alat  | -     | R       | C R     |
| T4 Pengembalian Alat  | -     | R       | C R     |
| T5 Perpanjangan Sewa  | -     | C R     | R U     |
| Laporan rekap         | -     | -       | R       |

## Data Master, Transaksi, dan Laporan

- Data master   : M1 Kategori Alat, M2 Metode Pembayaran, M3 Perlengkapan
- Transaksi     : T1 Pengajuan Sewa, T2 Pembayaran Sewa, T3 Serah Terima Alat, T4 Pengembalian Alat, T5 Perpanjangan Sewa
- Laporan       : Rekap data operasional dan transaksi menggunakan Query Builder

## Alur Singkat & Aturan Bisnis

1. Penyewa mendaftar/login, melihat katalog perlengkapan, lalu mengajukan sewa (T1) dan melakukan pembayaran (T2).
2. Admin memverifikasi pengajuan/pembayaran, lalu mencatat serah terima alat (T3) beserta pemeriksaan identitas penyewa.
3. Saat serah terima dicatat, stok tersedia perlengkapan berkurang sesuai jumlah yang diserahkan dan status transaksi diperbarui.
4. Penyewa dapat mengajukan perpanjangan sewa (T5) dan dilakukan pencatatan pengembalian alat (T4) beserta perhitungan denda bila ada.

## ERD

![ERD](docs/erd.jpeg)

## Struktur Folder Utama

```text
├── app/
│   ├── Http/Controllers/   # Controller fitur & admin
│   ├── Http/Middleware/    # Middleware autentikasi & role (RBAC)
│   └── Models/             # Model Eloquent
├── database/
│   ├── migrations/         # Skema tabel PostgreSQL
│   └── seeders/            # Seeder akun & data awal
├── docs/
│   └── erd.jpeg            # Diagram Entity Relationship
├── resources/views/        # Template Blade UI
├── routes/web.php          # Definisi route aplikasi
└── tests/                  # Pengujian otomatis (Feature & Unit)
