
{{-- Menggunakan layout utama CampRent --}}
@extends('app')

{{-- Mengatur judul halaman browser --}}
@section('title', 'Metode Pembayaran')

{{-- Memulai bagian konten halaman --}}
@section('content')

    {{-- Header halaman --}}
    <section class="dashboard-header">
        <h1 class="page-title">Metode Pembayaran</h1>
        <p class="page-description">
            Kelola metode pembayaran yang tersedia untuk penyewaan perlengkapan camping.
        </p>
    </section>

    {{-- Pesan sukses setelah tambah, edit, atau hapus data --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Pesan error jika proses gagal --}}
    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Card utama daftar metode pembayaran --}}
    <div class="card payment-card">

        {{-- Header daftar dan tombol tambah --}}
        <div class="payment-header">
            <h2>Daftar Metode Pembayaran</h2>

            {{-- Menuju halaman tambah metode pembayaran --}}
            <a href="{{ route('payment-methods.create') }}" class="btn">
                + Tambah Metode
            </a>
        </div>

        {{-- Form pencarian --}}
        <form method="GET"
              action="{{ route('payment-methods.index') }}"
              class="payment-search-form">

            {{-- Input kata kunci pencarian --}}
            <input
                type="text"
                name="search"
                placeholder="Cari nama metode pembayaran..."
                value="{{ request('search') }}"
            >

            {{-- Tombol menjalankan pencarian --}}
            <button type="submit" class="btn btn-small">
                Cari
            </button>

            {{-- Reset pencarian --}}
            <a href="{{ route('payment-methods.index') }}" class="btn-reset">
                Reset
            </a>
        </form>

        {{-- Tabel daftar metode pembayaran --}}
        <div class="payment-table-wrapper">
            <table class="payment-table">

                {{-- Kepala tabel --}}
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Metode</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                {{-- Isi tabel --}}
                <tbody>

                    {{-- Mengulang setiap data metode pembayaran --}}
                    @forelse ($paymentMethods as $paymentMethod)
                        <tr>

                            {{-- Nomor urut mengikuti pagination --}}
                            <td>
                                {{ $paymentMethods->firstItem() + $loop->index }}
                            </td>

                            {{-- Nama metode pembayaran --}}
                            <td>
                                <strong>{{ $paymentMethod->name }}</strong>
                            </td>

                            {{-- Deskripsi metode pembayaran --}}
                            <td>
                                {{ $paymentMethod->description ?? '-' }}
                            </td>

                            {{-- Status aktif atau tidak aktif --}}
                            <td>
                                @if ($paymentMethod->is_active)
                                    <span class="status-active">Aktif</span>
                                @else
                                    <span class="status-inactive">Tidak Aktif</span>
                                @endif
                            </td>

                            {{-- Tombol aksi edit dan hapus --}}
                            <td class="payment-actions">

                                {{-- Menuju halaman edit --}}
                                <a href="{{ route('payment-methods.edit', $paymentMethod->id) }}"
                                   class="btn-action-edit">
                                    Edit
                                </a>

                                {{-- Form untuk menghapus data --}}
                                <form
                                    action="{{ route('payment-methods.destroy', $paymentMethod->id) }}"
                                    method="POST"
                                    class="payment-delete-form"
                                    onsubmit="return confirm('Yakin ingin menghapus metode pembayaran ini?')"
                                >
                                    @csrf

                                    {{-- Mengubah method POST menjadi DELETE --}}
                                    @method('DELETE')

                                    {{-- Tombol hapus data --}}
                                    <button type="submit" class="btn-action-delete">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>

                    {{-- Ditampilkan jika belum ada data --}}
                    @empty
                        <tr>
                            <td colspan="5" class="payment-empty">
                                Belum ada metode pembayaran.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Navigasi pagination --}}
        <div class="payment-pagination">
            {{ $paymentMethods->links() }}
        </div>

    </div>

@endsection
