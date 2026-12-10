# Persewaan Alat Camping (CampRent)

Aplikasi web persewaan alat camping berbasis Laravel dan PostgreSQL. Penyewa dapat melihat katalog dan mengajukan sewa, sementara admin dan petugas mengelola stok, memproses pengajuan, serta mencatat pembayaran, serah terima, dan pengembalian alat.

Project UAS mata kuliah Pengembangan Perangkat Lunak Web (Framework) - Praktikum, Kelompok 6.

## Daftar Isi

1. [Teknologi](#teknologi)
2. [Anggota Kelompok](#anggota-kelompok)
3. [Hak Akses (RBAC)](#hak-akses-rbac)
4. [Data Master, Transaksi, dan Laporan](#data-master-transaksi-dan-laporan)
5. [Alur Singkat dan Aturan Bisnis](#alur-singkat-dan-aturan-bisnis)
6. [ERD](#erd)
7. [Cara Instalasi dan Menjalankan](#cara-instalasi-dan-menjalankan)
8. [Akun Seeder](#akun-seeder)
9. [Pengujian Otomatis](#pengujian-otomatis)
10. [Struktur Folder Utama](#struktur-folder-utama)

## Teknologi

- PHP 8.3+
- Laravel 13
- Blade
- PostgreSQL
- PHPUnit

## Anggota Kelompok

| Nama Lengkap | NIM | Tanggung Jawab | Master | Transaksi |
|---|---|---|---|---|
| Gressendy Zahwarani | 434251061 | Pengelolaan repository dan branch, autentikasi, RBAC, seeder akun | M1 Kategori Alat | T1 Pengajuan Sewa |
| Prissilya Naela Margareth Siregar | 434251071 | Layout Blade, halaman Guest, dashboard setiap role | M2 Metode Pembayaran | T2 Pembayaran Sewa |
| Tarisa Nayla Az Zahra | 434251046 | Pengujian otomatis, README dan ERD, Docker | M3 Perlengkapan | T3 Serah Terima Alat |
| Barby Laorena Vincent Tania | 434251055 | Laporan dengan Query Builder, review pull request | - | T4 Pengembalian Alat, T5 Perpanjangan Sewa |

## Hak Akses (RBAC)

Role disimpan di tabel `roles` dan dihubungkan ke tabel `users`. Pembatasan akses dilakukan di sisi server dengan middleware `CheckRole`. Halaman yang tidak diizinkan menghasilkan respons 403, atau pengalihan ke halaman login untuk Guest.

| Peran | Keterangan |
|---|---|
| Guest | Pengunjung yang belum login. Dapat melihat halaman publik, login, dan registrasi. |
| Admin | Mengelola data master, memproses pengajuan sewa, memverifikasi pembayaran, mencatat serah terima, memproses perpanjangan, melihat daftar dan detail pengembalian, serta melihat laporan. |
| Petugas | Mencatat pengembalian alat (T4) dan melihat daftar serta detail pengembalian. Tidak punya akses ke data master, pembayaran, serah terima, maupun laporan. |
| Penyewa | Mengajukan sewa, membayar, mengajukan perpanjangan, dan melihat data sewanya sendiri. |

### Matriks Hak Akses

`C` = create, `R` = read, `U` = update, `D` = delete, `-` = tidak ada akses.

| Fitur | Guest | Penyewa | Petugas | Admin |
|---|---|---|---|---|
| M1 Kategori Alat | - | R | - | C R U D |
| M2 Metode Pembayaran | - | R | - | C R U D |
| M3 Perlengkapan | R | R | - | C R U D |
| T1 Pengajuan Sewa | - | C R | - | R U |
| T2 Pembayaran Sewa | - | C | - | R U |
| T3 Serah Terima Alat | - | - | - | C R |
| T4 Pengembalian Alat | - | - | C R | R |
| T5 Perpanjangan Sewa | - | C R | - | R U |
| Laporan alat terlaris | - | - | - | R |

## Data Master, Transaksi, dan Laporan

- **Data master:** M1 Kategori Alat, M2 Metode Pembayaran, M3 Perlengkapan
- **Transaksi:** T1 Pengajuan Sewa, T2 Pembayaran Sewa, T3 Serah Terima Alat, T4 Pengembalian Alat, T5 Perpanjangan Sewa
- **Laporan:** Alat terlaris, dibuat dengan Query Builder (join, group by, dan fungsi agregat) dan dapat difilter berdasarkan tanggal

## Alur Singkat dan Aturan Bisnis

1. Penyewa mendaftar atau login, melihat katalog perlengkapan, lalu mengajukan sewa (T1) dan melakukan pembayaran (T2).
2. Admin memutuskan pengajuan dan memverifikasi pembayaran. Setelah itu, admin mencatat serah terima alat (T3). Pemeriksaan identitas penyewa dapat dicatat saat serah terima.
3. Saat serah terima dicatat, stok tersedia perlengkapan berkurang sesuai jumlah yang diserahkan dan status sewa diperbarui.
4. Penyewa dapat mengajukan perpanjangan sewa (T5). Petugas mencatat pengembalian alat (T4), termasuk kondisi alat dan denda keterlambatan bila ada.

Aturan penting:

- **Serah terima (T3):** alat dan jumlah diambil otomatis dari penyewaan yang dipilih. Pencatatan serah terima, pengurangan stok, dan perubahan status berjalan dalam satu `DB::transaction()` dengan `lockForUpdate()`. Bila stok salah satu alat kurang, semuanya dibatalkan. Satu penyewaan hanya dapat diserahkan sekali.
- **Perlengkapan (M3):** alat yang sudah pernah disewa tidak dapat dihapus. Stok tersedia tidak boleh melebihi stok total.
- **Pengembalian (T4):** tidak dapat dilakukan dua kali. Alat rusak atau hilang dicatat dan mempengaruhi stok.
- **Perpanjangan (T5):** maksimal 7 hari. Pengajuan ditolak bila bentrok dengan penyewaan lain yang berstatus disetujui.

## ERD

![ERD](docs/erd.jpeg)

## Cara Instalasi dan Menjalankan

Prasyarat: PHP, Composer, dan PostgreSQL sudah terpasang.

1. Clone repository dan install dependensi:

```bash
git clone https://github.com/gressendyz/Persewaan_Alat_Camping.git
cd Persewaan_Alat_Camping
composer install
cp .env.example .env
php artisan key:generate
```

Di Windows PowerShell, ganti `cp` dengan `copy`.

2. Buat database kosong di PostgreSQL, lalu atur koneksinya di file `.env`. Isi `APP_ENV=local` supaya akun demo dari seeder ikut dibuat:

```env
APP_ENV=local

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=user_postgres
DB_PASSWORD=password_postgres
```

3. Jalankan migrasi dan seeder, lalu jalankan server:

```bash
php artisan migrate --seed
php artisan serve
```

4. Buka `http://127.0.0.1:8000` di browser.

Untuk mengulang dari awal dengan data seeder,
