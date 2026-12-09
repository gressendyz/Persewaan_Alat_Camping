@extends('app')

@section('title', 'Dashboard')

@section('content')

<style>
    .admin-dashboard {
        max-width: 1180px;
        margin: 0 auto;
        padding: 15px 0 40px;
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

    .admin-stats {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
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
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .admin-menu-card {
        display: block;
        padding: 22px;
        background: #fff;
        border: 1px solid #eaece6;
        border-radius: 12px;
        text-decoration: none;
        transition: 0.2s ease;
    }

    .admin-menu-card:hover {
        border-color: #a9c3b1;
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(23,77,56,0.06);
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

    /* DASHBOARD PENYEWA */

    .tenant-dashboard {
        max-width: 1180px;
        margin: 0 auto;
    }

    @media (max-width: 900px) {
        .admin-stats {
            grid-template-columns: repeat(3, 1fr);
        }

        .admin-menu {
            grid-template-columns: repeat(2, 1fr);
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
            grid-template-columns: repeat(2, 1fr);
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
    }
</style>

@php
    $role = auth()->user()->role?->name;
@endphp

@if ($role === 'admin')

    <div class="admin-dashboard">

        {{-- HEADER --}}
        <section class="admin-welcome">
            <h1>Selamat Datang, {{ auth()->user()->name }}.</h1>
            <p>
                Kelola aktivitas penyewaan dan perlengkapan
                camping CampRent melalui halaman ini.
            </p>
        </section>

        {{-- STATISTIK --}}
        <h2 class="admin-heading">Ringkasan Data</h2>

        <section class="admin-stats">

            <div class="admin-stat">
                <div class="admin-stat-label">Kategori</div>
                <div class="admin-stat-value">{{ $totalKategori ?? 0 }}</div>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-label">Perlengkapan</div>
                <div class="admin-stat-value">{{ $totalPerlengkapan ?? 0 }}</div>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-label">Pengajuan Sewa</div>
                <div class="admin-stat-value">{{ $totalPengajuan ?? 0 }}</div>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-label">Pembayaran Menunggu</div>
                <div class="admin-stat-value">{{ $pembayaranMenunggu ?? 0 }}</div>
            </div>

            <div class="admin-stat">
                <div class="admin-stat-label">Serah Terima</div>
                <div class="admin-stat-value">{{ $totalSerahTerima ?? 0 }}</div>
            </div>

        </section>

        {{-- MENU --}}
        <h2 class="admin-heading">Menu Pengelolaan</h2>

        <section class="admin-menu">

            <a href="{{ route('categories.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">▦</div>
                <h3>Kategori Alat</h3>
                <p>Kelola kategori perlengkapan camping.</p>
                <span class="admin-menu-link">Kelola Kategori →</span>
            </a>

            <a href="{{ route('perlengkapan.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">⛺</div>
                <h3>Data Perlengkapan</h3>
                <p>Kelola data alat, harga sewa, dan stok.</p>
                <span class="admin-menu-link">Kelola Perlengkapan →</span>
            </a>

            <a href="{{ route('admin.rentals.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">▤</div>
                <h3>Pengajuan Sewa</h3>
                <p>Pantau dan proses pengajuan penyewaan.</p>
                <span class="admin-menu-link">Lihat Pengajuan →</span>
            </a>

            <a href="{{ route('admin.payments.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">◇</div>
                <h3>Pembayaran</h3>
                <p>Periksa dan verifikasi pembayaran pelanggan.</p>
                <span class="admin-menu-link">Kelola Pembayaran →</span>
            </a>

            <a href="{{ route('handovers.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">↔</div>
                <h3>Serah Terima</h3>
                <p>Catat penyerahan alat kepada penyewa.</p>
                <span class="admin-menu-link">Kelola Serah Terima →</span>
            </a>

            <a href="{{ route('payment-methods.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">₿</div>
                <h3>Metode Pembayaran</h3>
                <p>Atur metode pembayaran yang tersedia.</p>
                <span class="admin-menu-link">Kelola Metode →</span>
            </a>

            <a href="{{ route('admin.rental-extensions.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon">↗</div>
                <h3>Perpanjangan Sewa</h3>
                <p>Periksa dan proses pengajuan perpanjangan sewa.</p>
                <span class="admin-menu-link">Kelola Perpanjangan →</span>
            </a>

            <a href="{{ route('admin.reports.top-equipment') }}" class="admin-menu-card">
                <div class="admin-menu-icon">▥</div>
                <h3>Laporan Alat Terlaris</h3>
                <p>Lihat laporan perlengkapan yang paling sering disewa.</p>
                <span class="admin-menu-link">Lihat Laporan →</span>
            </a>

        </section>

    </div>

@elseif ($role === 'penyewa')

    {{-- DASHBOARD PENYEWA --}}
    <div class="tenant-dashboard">

        <section class="dashboard-header">
            <h1 class="page-title">
                Halo, {{ auth()->user()->name }}!
            </h1>

            <p class="page-description">
                Selamat datang di CampRent. Temukan perlengkapan camping
                dan ajukan penyewaan dengan mudah.
            </p>
        </section>

        <h2>Dashboard Penyewa</h2>

        <section class="features">

            <a href="{{ route('categories.browse') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>⛺ Kategori Alat</h3>
                <p>
                    Lihat berbagai kategori perlengkapan camping
                    yang tersedia untuk disewa.
                </p>
                <strong>Lihat Kategori →</strong>
            </a>

            <a href="{{ route('rentals.create') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>📋 Layanan CampRent</h3>
                <p>
                    Nikmati kemudahan menyewa perlengkapan
                    untuk kegiatan camping dan outdoor.
                </p>
                <strong>Mulai Sewa →</strong>
            </a>

        </section>

    </div>

@elseif ($role === 'petugas')

    {{-- DASHBOARD PETUGAS --}}
    <section class="dashboard-header">
        <h1 class="page-title">Dashboard Petugas</h1>
    </section>

    <section class="features">
        <a href="{{ route('handovers.index') }}" class="card">
            <h3>Serah Terima Alat</h3>
            <p>Catat penyerahan alat kepada penyewa.</p>
        </a>
    </section>

@else

    <div class="card">
        <h2>Akses Dashboard Belum Tersedia</h2>
        <p>Role akun kamu belum dikenali. Silakan hubungi administrator.</p>
    </div>

@endif

@endsection
