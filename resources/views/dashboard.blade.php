@extends('app')

@section('title', 'Dashboard')

@section('content')

    <style>
        .admin-dashboard {
            max-width: 1180px;
            margin: 0 auto;
            padding: 15px 0 40px;
        }

        /* ===== Gaya dasar (dipakai dashboard petugas) ===== */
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

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 38px;
        }

        .admin-stat {
            background: #fff;
            border: 1px solid #eaece6;
            border-radius: 12px;
            padding: 20px;
        }

        .admin-stat-label {
            color: #777f77;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .admin-stat-value {
            color: #174d38;
            font-size: 29px;
            font-weight: 800;
            line-height: 1.2;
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
            box-shadow: 0 7px 18px rgb(23 77 56 / 6%);
        }

        .admin-menu-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #edf3ed;
            border-radius: 9px;
            font-size: 19px;
            margin-bottom: 16px;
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

        /* ===== Dashboard admin ===== */
        .ad-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #b0703f;
            margin: 0 0 14px;
        }

        /* Banner */
        .ad-hero {
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            gap: 36px;
            align-items: center;
            background: #efece1;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 46px;
        }

        .ad-hero h1 {
            font-size: 38px;
            line-height: 1.15;
            color: #174d38;
            margin: 0 0 16px;
            font-weight: 800;
        }

        .ad-hero h1 span {
            color: #b0703f;
        }

        .ad-lead {
            color: #5d6b62;
            font-size: 15px;
            line-height: 1.8;
            max-width: 460px;
            margin: 0 0 24px;
        }

        .ad-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 22px;
        }

        .ad-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #174d38;
            color: #fff !important;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid #174d38;
            transition: 0.2s ease;
        }

        .ad-btn:hover {
            background: #0f3a29;
            border-color: #0f3a29;
        }

        .ad-btn--ghost {
            background: transparent;
            color: #174d38 !important;
        }

        .ad-btn--ghost:hover {
            background: #174d38;
            color: #fff !important;
        }

        .ad-checks {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            font-size: 12px;
            color: #5d6b62;
        }

        .ad-checks span::before {
            content: "✓";
            margin-right: 8px;
            color: #174d38;
            font-weight: 700;
        }

        .ad-hero-visual {
            position: relative;
            min-height: 300px;
            border-radius: 16px;
            overflow: hidden;
            background-color: #2f6f4f;
            background-size: cover;
            background-position: center;
        }

        .ad-hero-caption {
            position: absolute;
            left: 16px;
            right: 16px;
            bottom: 16px;
            background: rgba(23, 77, 56, 0.92);
            color: #fff;
            border-radius: 10px;
            padding: 14px 18px;
        }

        .ad-hero-caption small {
            display: block;
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #cfe3d6;
            margin-bottom: 4px;
        }

        .ad-hero-caption strong {
            font-size: 17px;
        }

        /* Kepala bagian */
        .ad-section {
            margin-bottom: 52px;
        }

        .ad-section-head {
            text-align: center;
            margin-bottom: 26px;
        }

        .ad-section-head .ad-eyebrow {
            margin-bottom: 8px;
        }

        .ad-section-head h2 {
            font-size: 28px;
            color: #174d38;
            margin: 0 0 8px;
            font-weight: 800;
        }

        .ad-section-head p {
            margin: 0;
            color: #6b7a70;
            font-size: 14px;
        }

        /* Kartu ringkasan */
        .ad-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .ad-stat {
            background: #fff;
            border: 1px solid #e6e3d6;
            border-radius: 14px;
            padding: 18px 20px;
        }

        .ad-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .ad-stat-label {
            color: #6b7a70;
            font-size: 12px;
            font-weight: 600;
        }

        .ad-stat-icon {
            font-size: 18px;
        }

        .ad-stat-value {
            color: #174d38;
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
        }

        .ad-stat--alert {
            background: #fff8e8;
            border-color: #f0d08a;
        }

        .ad-stat-note {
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

        /* Kartu menu */
        .ad-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .ad-card {
            position: relative;
            display: block;
            background: #fff;
            border: 1px solid #e6e3d6;
            border-radius: 14px;
            padding: 24px;
            color: #174d38;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .ad-card:hover {
            border-color: #b0c8b8;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgb(23 77 56 / 8%);
        }

        .ad-card:focus-visible {
            outline: 2px solid #286b4d;
            outline-offset: 3px;
        }

        .ad-card-num {
            position: absolute;
            top: 20px;
            right: 22px;
            font-size: 26px;
            font-weight: 800;
            color: #dcdfd0;
        }

        .ad-card-icon {
            display: block;
            font-size: 30px;
            margin-bottom: 18px;
            line-height: 1;
        }

        .ad-card h3 {
            color: #174d38;
            font-size: 16px;
            margin: 0 0 8px;
        }

        .ad-card p {
            color: #6b7a70;
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 16px;
        }

        .ad-card-link {
            color: #b0703f;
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

            .ad-hero {
                grid-template-columns: 1fr;
                padding: 28px;
            }

            .ad-hero-visual {
                min-height: 220px;
            }

            .ad-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .ad-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .admin-dashboard {
                padding: 10px 0 30px;
            }

            .admin-welcome h1 {
                font-size: 24px;
            }

            .admin-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .admin-stat {
                padding: 15px;
            }

            .admin-stat-value {
                font-size: 24px;
            }

            .admin-menu {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .ad-hero {
                padding: 22px 18px;
            }

            .ad-hero h1 {
                font-size: 28px;
            }

            .ad-section-head h2 {
                font-size: 22px;
            }

            .ad-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .ad-grid {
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
            {{-- Banner --}}
            <section class="ad-hero">
                <div>
                    <p class="ad-eyebrow">
                        Panel Admin · {{ now('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </p>

                    <h1>Selamat Datang, <span>{{ $user->name }}.</span></h1>

                    <p class="ad-lead">
                        Kelola aktivitas penyewaan dan perlengkapan camping CampRent dari satu halaman.
                    </p>

                    <div class="ad-actions">
                        <a href="{{ route('admin.rentals.index') }}" class="ad-btn">
                            Tinjau Pengajuan
                        </a>
                    </div>

                    <div class="ad-checks">
                        <span>{{ $totalPerlengkapan ?? 0 }} jenis alat</span>
                        <span>{{ $totalPengajuan ?? 0 }} pengajuan</span>
                        <span>{{ $totalSerahTerima ?? 0 }} serah terima</span>
                    </div>
                </div>

                <div class="ad-hero-visual"
                    style="background-image: linear-gradient(180deg, rgba(0,0,0,0) 45%, rgba(0,0,0,.3) 100%), url('{{ asset('images/dashboard-camping.webp') }}');">

                    <div class="ad-hero-caption">
                        <small>Kelola dengan mudah</small>
                        <strong>Pantau. Proses. Siap berpetualang.</strong>
                    </div>
                </div>
            </section>

            {{-- Ringkasan data --}}
            <section class="ad-section" aria-label="Ringkasan data penyewaan">
                <div class="ad-section-head">
                    <p class="ad-eyebrow">Ringkasan</p>
                    <h2>Kondisi Usaha Saat Ini</h2>
                    <p>Angka terkini dari seluruh data penyewaan.</p>
                </div>

                <div class="ad-stats">
                    <div class="ad-stat">
                        <div class="ad-stat-top">
                            <span class="ad-stat-label">Kategori</span>
                            <span class="ad-stat-icon" aria-hidden="true">🗂️</span>
                        </div>
                        <div class="ad-stat-value">{{ $totalKategori ?? 0 }}</div>
                    </div>

                    <div class="ad-stat">
                        <div class="ad-stat-top">
                            <span class="ad-stat-label">Perlengkapan</span>
                            <span class="ad-stat-icon" aria-hidden="true">⛺</span>
                        </div>
                        <div class="ad-stat-value">{{ $totalPerlengkapan ?? 0 }}</div>
                    </div>

                    <div class="ad-stat">
                        <div class="ad-stat-top">
                            <span class="ad-stat-label">Pengajuan Sewa</span>
                            <span class="ad-stat-icon" aria-hidden="true">📋</span>
                        </div>
                        <div class="ad-stat-value">{{ $totalPengajuan ?? 0 }}</div>
                    </div>

                    <div class="ad-stat {{ $adaPembayaranMenunggu ? 'ad-stat--alert' : '' }}">
                        <div class="ad-stat-top">
                            <span class="ad-stat-label">Pembayaran Menunggu</span>
                            <span class="ad-stat-icon" aria-hidden="true">💳</span>
                        </div>
                        <div class="ad-stat-value">{{ $pembayaranMenunggu ?? 0 }}</div>

                        @if ($adaPembayaranMenunggu)
                            <a href="{{ route('admin.payments.index') }}" class="ad-stat-note">
                                Perlu diperiksa →
                            </a>
                        @endif
                    </div>

                    <div class="ad-stat">
                        <div class="ad-stat-top">
                            <span class="ad-stat-label">Serah Terima</span>
                            <span class="ad-stat-icon" aria-hidden="true">🤝</span>
                        </div>
                        <div class="ad-stat-value">{{ $totalSerahTerima ?? 0 }}</div>
                    </div>
                </div>
            </section>

            {{-- Alur transaksi --}}
            <section class="ad-section" aria-label="Menu Transaksi">
                <div class="ad-section-head">
                    <p class="ad-eyebrow">Alur Transaksi</p>
                    <h2>Kelola Penyewaan dari Awal sampai Akhir</h2>
                    <p>Dari pengajuan penyewa sampai alat kembali ke gudang.</p>
                </div>

                <div class="ad-grid">
                    {{-- 01 Pengajuan Sewa --}}
                    <a href="{{ route('admin.rentals.index') }}" class="ad-card">
                        <span class="ad-card-num">01</span>
                        <span class="ad-card-icon" aria-hidden="true">📋</span>
                        <h3>Pengajuan Sewa</h3>
                        <p>Pantau dan proses pengajuan penyewaan.</p>
                        <span class="ad-card-link">Lihat Pengajuan →</span>
                    </a>

                    {{-- 02 Pembayaran --}}
                    <a href="{{ route('admin.payments.index') }}" class="ad-card">
                        <span class="ad-card-num">02</span>
                        <span class="ad-card-icon" aria-hidden="true">💳</span>
                        <h3>Pembayaran</h3>
                        <p>Periksa dan verifikasi pembayaran pelanggan.</p>
                        <span class="ad-card-link">Kelola Pembayaran →</span>
                    </a>

                    {{-- 03 Serah Terima --}}
                    <a href="{{ route('handovers.index') }}" class="ad-card">
                        <span class="ad-card-num">03</span>
                        <span class="ad-card-icon" aria-hidden="true">🤝</span>
                        <h3>Serah Terima</h3>
                        <p>Catat penyerahan alat kepada penyewa.</p>
                        <span class="ad-card-link">Kelola Serah Terima →</span>
                    </a>

                    {{-- 04 Pengembalian Alat --}}
                    <a href="{{ route('rental-returns.index') }}" class="ad-card">
                        <span class="ad-card-num">04</span>
                        <span class="ad-card-icon" aria-hidden="true">📥</span>
                        <h3>Pengembalian Alat</h3>
                        <p>Catat alat yang kembali, hitung denda, dan perbarui stok.</p>
                        <span class="ad-card-link">Kelola Pengembalian →</span>
                    </a>

                    {{-- 05 Perpanjangan Sewa --}}
                    <a href="{{ route('admin.rental-extensions.index') }}" class="ad-card">
                        <span class="ad-card-num">05</span>
                        <span class="ad-card-icon" aria-hidden="true">⏳</span>
                        <h3>Perpanjangan Sewa</h3>
                        <p>Kelola permintaan perpanjangan penyewaan.</p>
                        <span class="ad-card-link">Kelola Perpanjangan →</span>
                    </a>

                    {{-- 06 Laporan Alat Terlaris --}}
                    <a href="{{ route('admin.reports.top-equipment') }}" class="ad-card">
                        <span class="ad-card-num">06</span>
                        <span class="ad-card-icon" aria-hidden="true">📊</span>
                        <h3>Laporan Alat Terlaris</h3>
                        <p>Lihat perlengkapan yang paling banyak disewa untuk mengetahui produk favorit pelanggan.</p>
                        <span class="ad-card-link">Lihat Laporan →</span>
                    </a>

                    {{-- 07 Data Barang --}}
                    <a href="{{ route('perlengkapan.index') }}" class="ad-card">
                        <span class="ad-card-num">07</span>
                        <span class="ad-card-icon" aria-hidden="true">⛺</span>
                        <h3>Data Barang</h3>
                        <p>Kelola data perlengkapan camping, harga sewa, dan stok barang.</p>
                        <span class="ad-card-link">Kelola Barang →</span>
                    </a>

                    {{-- 08 Data Kategori --}}
                    <a href="{{ route('categories.index') }}" class="ad-card">
                        <span class="ad-card-num">08</span>
                        <span class="ad-card-icon" aria-hidden="true">🗂️</span>
                        <h3>Data Kategori</h3>
                        <p>Kelola kategori perlengkapan camping yang tersedia.</p>
                        <span class="ad-card-link">Kelola Kategori →</span>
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
                @foreach ([
                    'Belum Kembali' => $totalBelumKembali,
                    'Kembali Baik' => $totalKembaliBaik,
                    'Kembali Rusak' => $totalKembaliRusak,
                    'Hilang' => $totalHilang,
                ] as $label => $total)
                    <div class="admin-stat">
                        <div class="admin-stat-label">{{ $label }}</div>
                        <div class="admin-stat-value">
                            {{ number_format($total, 0, ',', '.') }} unit
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="admin-menu" aria-label="Menu Petugas">
                <a href="{{ route('rental-returns.index') }}" class="admin-menu-card">
                    <div class="admin-menu-icon" aria-hidden="true">↩</div>
                    <h3>Pengembalian Alat</h3>
                    <p>Periksa kelengkapan dan kondisi alat yang dikembalikan.</p>
                    <span class="admin-menu-link">Lihat Pengembalian →</span>
                </a>
            </section>
        </div>
    @endif
@endsection
