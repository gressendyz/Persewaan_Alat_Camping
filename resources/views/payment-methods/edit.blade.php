@extends('app')

@section('title', 'Edit Metode Pembayaran')

@section('content')

    <?php
    // Header halaman edit metode pembayaran
    ?>

    <section class="dashboard-header">
        <h1 class="page-title">Edit Metode Pembayaran</h1>
        <p class="page-description">
            Ubah informasi metode pembayaran yang sudah tersedia.
        </p>
    </section>

    <?php
    // Card utama untuk form edit metode pembayaran
    ?>

    <div class="card payment-card">

        <?php
        // Mengirim perubahan data ke fungsi update pada controller
        ?>

        <form action="{{ route('payment-methods.update', $paymentMethod->id) }}" method="POST">

            <?php
            // Token keamanan Laravel
            ?>
            @csrf

            <?php
            // Mengubah method POST menjadi PUT untuk proses update
            ?>
            @method('PUT')

            <?php
            // Input nama metode pembayaran dengan nilai lama dari database
            ?>

            <label for="name">Nama Metode Pembayaran</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $paymentMethod->name) }}"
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
            // Input deskripsi dengan nilai lama dari database
            ?>

            <label for="description">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                placeholder="Masukkan keterangan metode pembayaran"
            >{{ old('description', $paymentMethod->description) }}</textarea>

            <?php
            // Menampilkan pesan error validasi deskripsi
            ?>
            @error('description')
                <small class="form-error">{{ $message }}</small>
            @enderror

            <?php
            // Pilihan status berdasarkan data yang tersimpan
            ?>

            <label for="is_active">Status</label>
            <select id="is_active" name="is_active" required>

                <option value="1"
                    {{ old('is_active', (string) $paymentMethod->is_active) === '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('is_active', (string) $paymentMethod->is_active) === '0' ? 'selected' : '' }}>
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
            // Tombol untuk menyimpan perubahan atau membatalkan edit
            ?>

            <div class="payment-form-actions">

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

                <a href="{{ route('payment-methods.index') }}" class="btn-cancel">
                    Batal
                </a>

            </div>

        </form>
    </div>

@endsection
