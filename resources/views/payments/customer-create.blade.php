@extends('app')

@section('title', 'Checkout Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Checkout Pembayaran</h1>
        <p>Selesaikan pembayaran penyewaan alat camping.</p>
    </div>

    <a href="{{ route('rentals.index') }}" class="btn btn-outline">
        Kembali
    </a>
</div>

@if (session('status'))
    <p role="status">{{ session('status') }}</p>
@endif

@if ($errors->any())
    <div role="alert">
        <p>Periksa kembali pembayaranmu.</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <h2>Detail Penyewaan</h2>

    <p>Nomor Transaksi: #{{ $rental->id }}</p>

    <p>
        Tanggal Mulai:
        {{ $rental->tanggal_mulai->format('d-m-Y') }}
    </p>

    <p>
        Tanggal Kembali:
        {{ $rental->tanggal_kembali_rencana->format('d-m-Y') }}
    </p>

    <h3>Daftar Perlengkapan</h3>

    <table>
        <thead>
            <tr>
                <th>Perlengkapan</th>
                <th>Jumlah</th>
                <th>Tarif per Hari</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rental->details as $detail)
                <tr>
                    <td>{{ $detail->perlengkapan->nama }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>
                        Rp{{ number_format((float) $detail->tarif_harian, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>
        Total Biaya:
        Rp{{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
    </h3>
</div>

<div class="card">
    <h2>Metode Pembayaran</h2>

    <form
        action="{{ route('payments.customer.store', $rental) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="form-group">
            <label for="payment_method_id">Pilih Metode Pembayaran</label>

            <select
                name="payment_method_id"
                id="payment_method_id"
                required
            >
                <option value="">Pilih metode pembayaran</option>

                @foreach ($paymentMethods as $method)
                    <option
                        value="{{ $method->id }}"
                        data-method="{{ strtolower($method->name) }}"
                        {{ old('payment_method_id') == $method->id ? 'selected' : '' }}
                    >
                        {{ $method->name }}
                    </option>
                @endforeach
            </select>

            @error('payment_method_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Informasi Transfer BCA --}}
        <div id="bca-info" class="card" hidden>
            <h3>Transfer Bank BCA</h3>
            <p><strong>Nomor Rekening:</strong> 1234567890</p>
            <p><strong>Atas Nama:</strong> CAMPRENT DEMO</p>
            <p>
                <strong>Jumlah Transfer:</strong>
                Rp{{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
            </p>
            <p>
                <strong>Catatan:</strong>
                Informasi rekening ini hanya untuk simulasi tugas.
                Jangan melakukan transfer sungguhan.
            </p>
        </div>

        {{-- Informasi QRIS Demo --}}
        <div id="qris-info" class="card" hidden>
            <h3>Pembayaran QRIS</h3>

            <div style="
                border: 2px dashed #888;
                border-radius: 12px;
                padding: 30px 15px;
                text-align: center;
            ">
                <h2>QRIS DEMO</h2>
                <p>SIMULASI PEMBAYARAN</p>
                <p>BUKAN QRIS AKTIF</p>
                <strong>
                    Rp{{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
                </strong>
            </div>

            <p>
                QRIS ini hanya tampilan simulasi dan tidak dapat
                digunakan untuk melakukan pembayaran.
            </p>
        </div>

        {{-- Informasi Tunai --}}
        <div id="cash-info" class="card" hidden>
            <h3>Pembayaran Tunai</h3>
            <p>
                Silakan lakukan pembayaran secara langsung kepada Admin
                saat pengambilan perlengkapan.
            </p>
            <p>
                <strong>Jumlah yang harus dibayar:</strong>
                Rp{{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
            </p>
        </div>

        <div class="form-group" id="proof-group" hidden>
            <label for="proof_path">Bukti Pembayaran</label>

            <input
                type="file"
                name="proof_path"
                id="proof_path"
                accept=".jpg,.jpeg,.png,.pdf"
            >

            <small>
                Wajib untuk Transfer Bank dan QRIS.
                Untuk Tunai, tidak perlu mengunggah bukti.
                Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
            </small>

            @error('proof_path')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">
                Lanjutkan Pembayaran
            </button>

            <a href="{{ route('rentals.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('payment_method_id');

    const bcaInfo = document.getElementById('bca-info');
    const qrisInfo = document.getElementById('qris-info');
    const cashInfo = document.getElementById('cash-info');

    const proofGroup = document.getElementById('proof-group');
    const proofInput = document.getElementById('proof_path');

    function updatePaymentInfo() {
        const selected = select.options[select.selectedIndex];
        const method = selected?.dataset.method || '';

        bcaInfo.hidden = true;
        qrisInfo.hidden = true;
        cashInfo.hidden = true;
        proofGroup.hidden = true;

        proofInput.required = false;

        if (method.includes('transfer') || method.includes('bca')) {
            bcaInfo.hidden = false;
            proofGroup.hidden = false;
            proofInput.required = true;
        } else if (method.includes('qris')) {
            qrisInfo.hidden = false;
            proofGroup.hidden = false;
            proofInput.required = true;
        } else if (method.includes('tunai')) {
            cashInfo.hidden = false;
        }
    }

    select.addEventListener('change', updatePaymentInfo);
    updatePaymentInfo();
});
</script>
@endsection
