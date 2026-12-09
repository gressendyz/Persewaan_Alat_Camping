
@extends('app')

@section('title', 'Tambah Metode Pembayaran')

@section('content')

    <?php
    // Header halaman tambah metode pembayaran
    ?>

    <section class="dashboard-header">
        <h1 class="page-title">Tambah Metode Pembayaran</h1>
        <p class="page-description">
            Tambahkan metode pembayaran baru untuk transaksi penyewaan.
        </p>
    </section>

    <?php
    // Card utama untuk form tambah metode pembayaran
    ?>

    <div class="card payment-card">

        <?php
        // Form mengirim data ke fungsi store pada PaymentMethodController
        ?>

        <form action="{{ route('payment-methods.store') }}" method="POST">

            <?php
            // Token keamanan Laravel untuk mencegah CSRF
            ?>
            @csrf

            <?php
            // Input nama metode pembayaran
            ?>
            <label for="name">Nama Metode Pembayaran</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Transfer Bank, QRIS, Tunai"
                required
            >

            <?php
            // Menampilkan pesan error validasi nama
            ?>
            @error('name')
                <small class="form-error">{{ $message }}</small>
            @enderror

            <?php
            // Input deskripsi metode pembayaran
            ?>
            <label for="description">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Masukkan keterangan metode pembayaran (opsional)"
            >{{ old('description') }}</textarea>

            <?php
            // Menampilkan pesan error validasi deskripsi
            ?>
            @error('description')
                <small class="form-error">{{ $message }}</small>
            @enderror

            <?php
            // Pilihan status aktif atau tidak aktif
            ?>
            <label for="is_active">Status</label>
            <select id="is_active" name="is_active" required>
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            <?php
            // Menampilkan pesan error validasi status
            ?>
            @error('is_active')
                <small class="form-error">{{ $message }}</small>
            @enderror

            <?php
            // Tombol simpan dan batal
            ?>
            <div class="payment-form-actions">

                <button type="submit" class="btn">
                    Simpan
                </button>

                <a href="{{ route('payment-methods.index') }}" class="btn-cancel">
                    Batal
                </a>

            </div>

        </form>
    </div>

@endsection
