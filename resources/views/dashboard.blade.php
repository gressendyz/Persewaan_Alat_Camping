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

    .admin-menu-card:focus-visible {
        outline: 2px solid #286b4d;
        outline-offset: 3px;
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
    }
</style>

@php
    $user = auth()->user();
    $role = $user?->role?->name;
@endphp

@if ($role === 'admin')
    <div class="admin-dashboard">
        <section class="admin-welcome">
            <h1>Selamat Datang, {{ $user->name }}.</h1>
            <p>Kelola aktivitas penyewaan dan perlengkapan camping CampRent melalui halaman ini.</p>
        </section>

        <h2 class="admin-heading">Ringkasan Data</h2>

        <section class="admin-stats" aria-label="Ringkasan data penyewaan">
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

        <h2 class="admin-heading">Menu Pengelolaan</h2>

        <section class="admin-menu" aria-label="Menu Admin">
            <a href="{{ route('categories.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">▦</div>
                <h3>Kategori Alat</h3>
                <p>Kelola kategori perlengkapan camping.</p>
                <span class="admin-menu-link">Kelola Kategori →</span>
            </a>

            <a href="{{ route('perlengkapan.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">⛺</div>
                <h3>Data Perlengkapan</h3>
                <p>Kelola data alat, harga sewa, dan stok.</p>
                <span class="admin-menu-link">Kelola Perlengkapan →</span>
            </a>

            <a href="{{ route('admin.rentals.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">▤</div>
                <h3>Pengajuan Sewa</h3>
                <p>Pantau dan proses pengajuan penyewaan.</p>
                <span class="admin-menu-link">Lihat Pengajuan →</span>
            </a>

            <a href="{{ route('admin.payments.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">◇</div>
                <h3>Pembayaran</h3>
                <p>Periksa dan verifikasi pembayaran pelanggan.</p>
                <span class="admin-menu-link">Kelola Pembayaran →</span>
            </a>

            <a href="{{ route('handovers.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">↔</div>
                <h3>Serah Terima</h3>
                <p>Catat penyerahan alat kepada penyewa.</p>
                <span class="admin-menu-link">Kelola Serah Terima →</span>
            </a>

            <a href="{{ route('payment-methods.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">₿</div>
                <h3>Metode Pembayaran</h3>
                <p>Atur metode pembayaran yang tersedia.</p>
                <span class="admin-menu-link">Kelola Metode →</span>
            </a>

            <a href="{{ route('admin.rental-extensions.index') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">↗</div>
                <h3>Perpanjangan Sewa</h3>
                <p>Periksa dan proses pengajuan perpanjangan sewa.</p>
                <span class="admin-menu-link">Kelola Perpanjangan →</span>
            </a>

            <a href="{{ route('admin.reports.top-equipment') }}" class="admin-menu-card">
                <div class="admin-menu-icon" aria-hidden="true">▥</div>
                <h3>Laporan Alat Terlaris</h3>
                <p>Lihat laporan perlengkapan yang paling sering disewa.</p>
                <span class="admin-menu-link">Lihat Laporan →</span>
            </a>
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
