@extends('app')

@section('title', 'Edit Metode Pembayaran')

@section('content')
    @php
        $labelStyle = 'display: block; margin: 0 0 6px 0; font-weight: 600; font-size: 14px;';
        $inputStyle =
            'width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;';
    @endphp

    <section class="dashboard-header">
        <h1 class="page-title">Edit Metode Pembayaran</h1>
        <p class="page-description">
            Ubah informasi metode pembayaran yang sudah tersedia.
        </p>
    </section>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('payment-methods.update', $paymentMethod->id) }}" method="POST" class="inline-form"
            style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="name" style="{{ $labelStyle }}">
                    Nama Metode Pembayaran <span style="color: #b91c1c;">*</span>
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $paymentMethod->name) }}"
                    placeholder="Contoh: Transfer Bank, QRIS, Tunai" required style="{{ $inputStyle }}">

                @error('name')
                    <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="description" style="{{ $labelStyle }}">
                    Deskripsi <span style="font-weight: 400; color: #6b7280;">(opsional)</span>
                </label>
                <textarea id="description" name="description" rows="4" placeholder="Masukkan keterangan metode pembayaran"
                    style="{{ $inputStyle }} resize: vertical;">{{ old('description', $paymentMethod->description) }}</textarea>

                @error('description')
                    <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="margin-bottom: 18px;">
                <label for="is_active" style="{{ $labelStyle }}">Status</label>
                <select id="is_active" name="is_active" required style="{{ $inputStyle }}">
                    <option value="1"
                        {{ old('is_active', (string) $paymentMethod->is_active) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ old('is_active', (string) $paymentMethod->is_active) === '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                @error('is_active')
                    <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
                @enderror
            </div>

            <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn" style="margin: 0;">Simpan Perubahan</button>
                <a href="{{ route('payment-methods.index') }}"
                    style="display: inline-block; padding: 9px 18px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
