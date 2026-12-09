@extends('app')

@section('title', 'Tambah Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Pembayaran</h1>
        <p>Catat pembayaran transaksi penyewaan alat camping.</p>
    </div>

    <a href="{{ route('payments.index') }}" class="btn btn-outline">
        Kembali
    </a>
</div>

<div class="card">
    <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="rental_id">Transaksi Penyewaan</label>
            <select name="rental_id" id="rental_id" required>
                <option value="">Pilih transaksi penyewaan</option>
                @foreach ($rentals as $rental)
                    <option value="{{ $rental->id }}" {{ old('rental_id') == $rental->id ? 'selected' : '' }}>
                        #{{ $rental->id }} - {{ $rental->user->name ?? 'Penyewa' }} - Rp {{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
            @error('rental_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="payment_method_id">Metode Pembayaran</label>
            <select name="payment_method_id" id="payment_method_id" required>
                <option value="">Pilih metode pembayaran</option>
                @foreach ($paymentMethods as $method)
                    <option value="{{ $method->id }}" {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                        {{ $method->name }}
                    </option>
                @endforeach
            </select>
            @error('payment_method_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="amount">Nominal Pembayaran</label>
            <input
                type="number"
                name="amount"
                id="amount"
                min="1"
                step="0.01"
                value="{{ old('amount') }}"
                placeholder="Masukkan nominal pembayaran"
                required
            >
            @error('amount')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="paid_at">Tanggal dan Waktu Pembayaran</label>
            <input
                type="datetime-local"
                name="paid_at"
                id="paid_at"
                value="{{ old('paid_at') }}"
                required
            >
            @error('paid_at')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="proof_path">Bukti Pembayaran (Opsional)</label>
            <input
                type="file"
                name="proof_path"
                id="proof_path"
                accept=".jpg,.jpeg,.png,.pdf"
            >
            <small>Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.</small>
            @error('proof_path')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">
                Simpan Pembayaran
            </button>

            <a href="{{ route('payments.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
