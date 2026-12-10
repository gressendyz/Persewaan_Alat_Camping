@extends('app')

@section('title', 'Dashboard')

@section('content')

    <style>
        .admin-dashboard {
            max-width: 1180px;
            margin: 0 auto;
            padding: 15px 0 40px;
        }

        /* Banner sambutan */
        .admin-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #174d38 0%, #2f6f4f 100%);
            color: #fff;
            border-radius: 16px;
            padding: 30px 32px;
            margin-bottom: 30px;
        }

        .admin-hero::after {
            content: "⛺";
            position: absolute;
            right: 28px;
            bottom: -18px;
            font-size: 120px;
            opacity: 0.12;
            line-height: 1;
        }

        .admin-hero-date {
            margin: 0 0 6px;
            font-size: 13px;
            color: #cfe6d7;
        }

        .admin-hero h1 {
            color: #fff;
            font-size: 28px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .admin-hero p {
            color: #dcefe2;
            margin: 0;
            font-size: 14px;
            max-width: 560px;
        }

        .admin-quick {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .admin-quick a {
            display: inline-block;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #fff;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .admin-quick a:hover {
            background: #fff;
            color: #174d38;
        }

        .admin-welcome {
            margin-bottom: 35px;
        }

        .admin-welcome h1 {
            color: #174d38;
            font-size: 30px;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .admin-welcome p {
            color: #777f77;
            margin: 0;
            font-size: 14px;
        }

        .admin-heading {
            color: #26342c;
            font-size: 19px;
            margin: 0 0 18px;
        }

        /* Kartu ringkasan */
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 38px;
        }

        .admin-stat {
            background: #fff;
            border: 1px solid #eaece6;
            border-top: 4px solid #2f6f4f;
            border-radius: 12px;
            padding: 18px 20px;
        }

        .admin-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .admin-stat-label {
            color: #777f77;
            font-size: 12px;
            font-weight: 600;
        }

        .admin-stat-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #edf3ed;
            font-size: 16px;
        }

        .admin-stat-value {
            color: #174d38;
            font-size: 29px;
            font-weight: 800;
            line-height: 1.2;
        }

        .admin-stat--teal {
            border-top-color: #0f8b8d;
        }

        .admin-stat--teal .admin-stat-icon {
            background: #e0f2f2;
        }

        .admin-stat--blue {
            border-top-color: #3b6fd4;
        }

        .admin-stat--blue .admin-stat-icon {
            background: #e6edfb;
        }

        .admin-stat--amber {
            border-top-color: #d99a1c;
        }

        .admin-stat--amber .admin-stat-icon {
            background: #fdf0d5;
        }

        .admin-stat--purple {
            border-top-color: #7c5cc4;
        }

        .admin-stat--purple .admin-stat-icon {
            background: #ece6f8;
        }

        /* Kartu yang perlu perhatian */
        .admin-stat--alert {
            background: #fff8e8;
            border-color: #f0d08a;
            border-top-color: #d99a1c;
        }

        .admin-stat-note {
            display: inline-block;
            margin-top: 8px;
            font-size: 11px;
            font-weight: 700;
            color: #92400e;
            background: #fde9b8;
            padding: 3px 9px;
            border-radius: 999px;
            text-decoration: none;
        }

        /* Kelompok menu */
        .admin-group {
            margin-bottom: 34px;
        }

        .admin-group-title {
            display: flex;
            align-items: baseline;
            gap: 10px;
            margin: 0 0 14px;
        }

        .admin-group-title h2 {
            color: #26342c;
            font-size: 18px;
            margin: 0;
        }

        .admin-group-title span {
            color: #777f77;
            font-size: 13px;
        }

        .admin-menu {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .admin-menu-card {
            display: block;
            padding: 22px;
            background: #fff;
            border: 1px solid #eaece6;
            border-radius: 12px;
            color: #174d38;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .admin-menu-card:hover {
            border-color: #a9c3b1;
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgb(23 77 56 / 8%);
        }

        .admin-menu-card:focus-visible {
            outline: 2px solid #286b4d;
            outline-offset: 3px;
        }

        .admin-menu-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf3ed;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .admin-menu-icon--blue {
            background: #e6edfb;
        }

        .admin-menu-icon--green {
            background: #e3f1e7;
        }

        .admin-menu-icon--amber {
            background: #fdf0d5;
        }

        .admin-menu-card h3 {
            color: #174d38;
            font-size: 15px;
            margin: 0 0 7px;
        }

        .admin-menu-card p {
            color: #777f77;
            font-size: 12px;
            line-height: 1.7;
            margin: 0 0 15px;
        }

        .admin-menu-link {
            color: #286b4d;
            font-size: 12px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .admin-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .admin-menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .admin-dashboard {
                padding: 10px 0 30px;
            }

            .admin-hero {
                padding: 22px 20px;
            }

            .admin-hero h1,
            .admin-welcome h1 {
                font-size: 22px;
            }

            .admin-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .admin-stat {
                padding: 14px;
            }

            .admin-stat-value {
                font-size: 24px;
            }

            .admin-menu {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>

    @php
        $user = auth()->user();
        $role = $user?->role?->name;
    @endphp

    @if ($role === 'admin')
        @php
            $adaPembayaranMenunggu = ($pembayaranMenunggu ?? 0) > 0;
        @endphp

        <div class="admin-dashboard">
            {{-- Banner sambutan dengan pintasan tindakan cepat --}}
            <section class="admin-hero">
                <p class="admin-hero-date">
                    {{ now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </p>
                <h1>Selamat Datang, {{ $user->name }}.</h1>
                <p>Kelola aktivitas penyewaan dan perlengkapan camping CampRent melalui halaman ini.</p>

                <div class="admin-quick">
                    <a href="{{ route('admin.rentals.index') }}">Tinjau Pengajuan</a>
                    <a href="{{ route('handovers.create') }}">Catat Serah Terima</a>
                    <a href="{{ route('rental-returns.create') }}">Catat Pengembalian</a>
                </div>
            </section>

            <h2 class="admin-heading">Ringkasan Data</h2>

            <section class="admin-stats" aria-label="Ringkasan data penyewaan">
                <div class="admin-stat">
                    <div class="admin-stat-top">
                        <span class="admin-stat-label">Kategori</span>
                        <span class="admin-stat-icon" aria-hidden="true">🗂️</span>
                    </div>
                    <div class="admin-stat-value">{{ $totalKategori ?? 0 }}</div>
                </div>

                <div class="admin-stat admin-stat--teal">
                    <div class="admin-stat-top">
                        <span class="admin-stat-label">Perlengkapan</span>
                        <span class="admin-stat-icon" aria-hidden="true">⛺</span>
                    </div>
                    <div class="admin-stat-value">{{ $totalPerlengkapan ?? 0 }}</div>
                </div>

                <div class="admin-stat admin-stat--blue">
                    <div class="admin-stat-top">
                        <span class="admin-stat-label">Pengajuan Sewa</span>
                        <span class="admin-stat-icon" aria-hidden="true">📋</span>
                    </div>
                    <div class="admin-stat-value">{{ $totalPengajuan ?? 0 }}</div>
                </div>

                <div class="admin-stat admin-stat--amber {{ $adaPembayaranMenunggu ? 'admin-stat--alert' : '' }}">
                    <div class="admin-stat-top">
                        <span class="admin-stat-label">Pembayaran Menunggu</span>
                        <span class="admin-stat-icon" aria-hidden="true">💳</span>
                    </div>
                    <div class="admin-stat-value">{{ $pembayaranMenunggu ?? 0 }}</div>
                    @if ($adaPembayaranMenunggu)
                        <a href="{{ route('admin.payments.index') }}" class="admin-stat-note">Perlu diperiksa →</a>
                    @endif
                </div>

                <div class="admin-stat admin-stat--purple">
                    <div class="admin-stat-top">
                        <span class="admin-stat-label">Serah Terima</span>
                        <span class="admin-stat-icon" aria-hidden="true">🤝</span>
                    </div>
                    <div class="admin-stat-value">{{ $totalSerahTerima ?? 0 }}</div>
                </div>
            </section>

            {{-- Kelompok 1: alur transaksi sewa --}}
            <section class="admin-group" aria-label="Menu Transaksi">
                <div class="admin-group-title">
                    <h2>Transaksi Sewa</h2>
                    <span>Dari pengajuan sampai alat kembali</span>
                </div>

                <div class="admin-menu">
                    <a href="{{ route('admin.rentals.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--blue" aria-hidden="true">📋</div>
                        <h3>Pengajuan Sewa</h3>
                        <p>Pantau dan proses pengajuan penyewaan.</p>
                        <span class="admin-menu-link">Lihat Pengajuan →</span>
                    </a>

                    <a href="{{ route('admin.payments.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--blue" aria-hidden="true">💳</div>
                        <h3>Pembayaran</h3>
                        <p>Periksa dan verifikasi pembayaran pelanggan.</p>
                        <span class="admin-menu-link">Kelola Pembayaran →</span>
                    </a>

                    <a href="{{ route('handovers.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--blue" aria-hidden="true">🤝</div>
                        <h3>Serah Terima</h3>
                        <p>Catat penyerahan alat kepada penyewa.</p>
                        <span class="admin-menu-link">Kelola Serah Terima →</span>
                    </a>

                    <a href="{{ route('rental-returns.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--blue" aria-hidden="true">📥</div>
                        <h3>Pengembalian Alat</h3>
                        <p>Catat alat yang kembali, hitung denda, dan perbarui stok.</p>
                        <span class="admin-menu-link">Kelola Pengembalian →</span>
                    </a>

                    <a href="{{ route('admin.rental-extensions.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--blue" aria-hidden="true">⏳</div>
                        <h3>Perpanjangan Sewa</h3>
                        <p>Periksa dan proses pengajuan perpanjangan sewa.</p>
                        <span class="admin-menu-link">Kelola Perpanjangan →</span>
                    </a>
                </div>
            </section>

            {{-- Kelompok 2: data master --}}
            <section class="admin-group" aria-label="Menu Data Master">
                <div class="admin-group-title">
                    <h2>Data Master</h2>
                    <span>Data dasar yang dipakai transaksi</span>
                </div>

                <div class="admin-menu">
                    <a href="{{ route('categories.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--green" aria-hidden="true">🗂️</div>
                        <h3>Kategori Alat</h3>
                        <p>Kelola kategori perlengkapan camping.</p>
                        <span class="admin-menu-link">Kelola Kategori →</span>
                    </a>

                    <a href="{{ route('perlengkapan.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--green" aria-hidden="true">⛺</div>
                        <h3>Data Perlengkapan</h3>
                        <p>Kelola data alat, harga sewa, dan stok.</p>
                        <span class="admin-menu-link">Kelola Perlengkapan →</span>
                    </a>

                    <a href="{{ route('payment-methods.index') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--green" aria-hidden="true">💰</div>
                        <h3>Metode Pembayaran</h3>
                        <p>Atur metode pembayaran yang tersedia.</p>
                        <span class="admin-menu-link">Kelola Metode →</span>
                    </a>
                </div>
            </section>

            {{-- Kelompok 3: laporan --}}
            <section class="admin-group" aria-label="Menu Laporan">
                <div class="admin-group-title">
                    <h2>Laporan</h2>
                    <span>Rekap untuk memantau usaha</span>
                </div>

                <div class="admin-menu">
                    <a href="{{ route('admin.reports.top-equipment') }}" class="admin-menu-card">
                        <div class="admin-menu-icon admin-menu-icon--amber" aria-hidden="true">📊</div>
                        <h3>Laporan Alat Terlaris</h3>
                        <p>Lihat laporan perlengkapan yang paling sering disewa.</p>
                        <span class="admin-menu-link">Lihat Laporan →</span>
                    </a>
                </div>
            </section>
        </div>
    @elseif ($role === 'petugas')
        <div class="admin-dashboard">
            <section class="admin-welcome">
                <h1>Selamat Datang, {{ $user->name }}.</h1>
                <p>Pantau alat yang masih disewa dan catat kondisi alat yang dikembalikan.</p>
            </section>

            <h2 class="admin-heading">Ringkasan Pengembalian</h2>

            <section class="admin-stats" aria-label="Ringkasan pengembalian alat">
                <div class="admin-stat">
                    <div class="admin-stat-label">Belum Kembali</div>
                    <div class="admin-stat-value">{{ number_format($totalBelumKembali, 0, ',', '.') }} unit</div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-label">Kembali Baik</div>
                    <div class="admin-stat-value">{{ number_format($totalKembaliBaik, 0, ',', '.') }} unit</div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-label">Kembali Rusak</div>
                    <div class="admin-stat-value">{{ number_format($totalKembaliRusak, 0, ',', '.') }} unit</div>
                </div>

                <div class="admin-stat">
                    <div class="admin-stat-label">Hilang</div>
                    <div class="admin-stat-value">{{ number_format($totalHilang, 0, ',', '.') }} unit</div>
                </div>
            </section>

            <h2 class="admin-heading">Menu Pengelolaan</h2>

            <section class="admin-menu" aria-label="Menu Petugas">
                <a href="{{ route('rental-returns.index') }}" class="admin-menu-card">
                    <div class="admin-menu-icon" aria-hidden="true">↩</div>
                    <h3>Pengembalian Alat</h3>
                    <p>Periksa kelengkapan dan kondisi alat yang dikembalikan.</p>
                    <span class="admin-menu-link">Lihat Pengembalian →</span>
                </a>
            </section>
        </div>
    @else
        <div class="admin-dashboard">
            <div class="admin-stat">
                <h2 class="admin-heading">Akses Dashboard Belum Tersedia</h2>
                <p>Hubungi administrator jika akunmu memerlukan akses dashboard.</p>
            </div>
        </div>
    @endif

@endsection
