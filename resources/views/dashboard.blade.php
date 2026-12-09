@extends('app')

@section('title', 'Dashboard')

@section('content')
    @php
        $role = auth()->user()->role?->name;
    @endphp

    @if ($role === 'admin')
        <section class="dashboard-header">
            <h1 class="page-title">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>

            <p class="page-description">
                Selamat datang di halaman pengelolaan CampRent.
                Kelola perlengkapan camping dan pengajuan penyewaan melalui sistem ini.
            </p>
        </section>

        <h2>Dashboard Admin</h2>

        <section class="features">
            <a href="{{ route('categories.index') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>📂 Kategori Alat</h3>
                <p>Kelola kategori perlengkapan camping yang tersedia di CampRent.</p>
                <strong>Modul M1 →</strong>
            </a>

            <a href="{{ route('admin.rentals.index') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>📋 Pengajuan Sewa</h3>
                <p>Pantau dan kelola pengajuan penyewaan yang dilakukan pelanggan.</p>
                <strong>Tinjau Pengajuan →</strong>
            </a>

            <a href="{{ route('payment-methods.index') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>💳 Metode Pembayaran</h3>
                <p>Kelola metode pembayaran yang tersedia untuk transaksi penyewaan perlengkapan camping.</p>
            </a>

            <div class="card">
                <h3>👥 Informasi Pengguna</h3>
                <p>Lihat informasi dan aktivitas pengguna dalam sistem CampRent.</p>
            </div>
        </section>
    @elseif ($role === 'penyewa')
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
                <p>Lihat berbagai kategori perlengkapan camping yang tersedia untuk disewa.</p>
                <strong>Lihat Kategori →</strong>
            </a>

            <a href="{{ route('rentals.create') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>📝 Ajukan Sewa</h3>
                <p>Pilih perlengkapan dan buat pengajuan sewa baru.</p>
            </a>

            <a href="{{ route('rentals.index') }}"
               class="card"
               style="text-decoration: none; color: inherit; display: block;">
                <h3>📋 Pengajuan Saya</h3>
                <p>Lihat status pengajuan dan riwayat sewa.</p>
            </a>

            <div class="card">
                <h3>🏕️ Layanan CampRent</h3>
                <p>Nikmati kemudahan menyewa perlengkapan untuk kegiatan camping dan outdoor.</p>
            </div>
        </section>

        @elseif ($role === 'petugas')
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
