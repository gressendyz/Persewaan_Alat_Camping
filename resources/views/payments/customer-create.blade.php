@extends('app')

@section('title', 'Checkout Pembayaran')

@section('content')

<style>
    .checkout {max-width:1000px;margin:auto;padding:40px 25px 60px;color:#344b3c}
    .checkout h1,.checkout h2,.checkout h3 {color:#174d38}
    .checkout h1 {font-size:32px;margin:8px 0}
    .checkout p {line-height:1.7}
    .checkout-card {background:#fff;border:1px solid #e5ece5;border-radius:15px;padding:25px;margin-bottom:22px;box-shadow:0 5px 20px #174d3809}
    .checkout-muted {color:#89928b;font-size:13px}
    .checkout-header {display:flex;justify-content:space-between;gap:15px;align-items:center;margin-bottom:25px}
    .checkout a {text-decoration:none}
    .checkout-link {color:#286b4d;font-weight:700;font-size:13px}
    .checkout-info {background:#f2f7f1;padding:15px;border-radius:9px;margin:15px 0}
    .checkout-dates {display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .checkout-date {border:1px solid #e8eee8;border-radius:9px;padding:14px}
    .checkout-table {width:100%;border-collapse:collapse;min-width:400px}
    .checkout-table th,.checkout-table td {padding:13px;text-align:left;border-bottom:1px solid #edf0eb;font-size:13px}
    .checkout-table th {background:#f3f7f2;color:#45634e}
    .checkout-table-wrap {overflow-x:auto}
    .checkout-total {display:flex;justify-content:space-between;gap:10px;align-items:center;background:#174d38;color:white;padding:18px;border-radius:10px;margin-top:18px}
    .checkout-total strong {font-size:22px}
    .checkout label {display:block;font-size:13px;font-weight:700;margin-bottom:9px}
    .checkout select,.checkout input[type=file] {width:100%;box-sizing:border-box;padding:12px;border:1px solid #dce6dc;border-radius:8px;background:#fbfcfa;font:inherit}
    .checkout-group {margin:18px 0}
    .checkout-method {background:#f5f8f4;border:1px solid #dce9dd;border-radius:10px;padding:18px;margin:15px 0}
    .checkout-method[hidden],#proof-group[hidden] {display:none}
    .checkout-method h3 {margin-top:0}
    .checkout-warning {background:#fff6e7;padding:10px;border-radius:7px;color:#95621d;font-size:12px}
    .checkout-qris {background:white;border:2px dashed #9bb7a0;border-radius:10px;padding:25px;text-align:center;margin:15px auto;max-width:300px}
    .checkout-qris strong {display:block;font-size:20px;color:#174d38}
    .checkout-actions {display:flex;justify-content:flex-end;gap:12px;margin-top:22px}
    .checkout-btn {padding:13px 20px;border:0;border-radius:8px;background:#174d38;color:white;font-weight:700;cursor:pointer}
    .checkout-btn:hover {background:#286b4d}
    .checkout-cancel {padding:12px 18px;border:1px solid #dce6dc;border-radius:8px;color:#58685b}
    .checkout-alert {padding:14px;border-radius:9px;margin-bottom:18px;font-size:13px}
    .checkout-success {background:#edf8ef;color:#286b45}
    .checkout-error {background:#fff1ef;color:#a33d34}
    .checkout-error ul {margin-bottom:0}
    @media(max-width:600px) {
        .checkout {padding:25px 14px}
        .checkout-card {padding:18px}
        .checkout-header {align-items:flex-start;flex-direction:column}
        .checkout h1 {font-size:26px}
        .checkout-dates {grid-template-columns:1fr}
        .checkout-actions {flex-direction:column}
        .checkout-btn,.checkout-cancel {text-align:center;width:100%;box-sizing:border-box}
        .checkout-total strong {font-size:18px}
    }
</style>

<div class="checkout">

    {{-- HEADER --}}
    <div class="checkout-header">
        <div>
            <span class="checkout-muted">CAMPRENT PAYMENT</span>
            <h1>Checkout Pembayaran</h1>
            <p class="checkout-muted">Selesaikan pembayaran penyewaan alat camping.</p>
        </div>
        <a href="{{ route('rentals.index') }}" class="checkout-link">← Kembali</a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('status'))
        <div class="checkout-alert checkout-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="checkout-alert checkout-error">
            <strong>Periksa kembali pembayaranmu.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DETAIL SEWA --}}
    <section class="checkout-card">
        <h2>01. Detail Penyewaan</h2>
        <p class="checkout-info">
            <strong>Nomor Transaksi:</strong> #{{ $rental->id }}
        </p>

        <div class="checkout-dates">
            <div class="checkout-date">
                <span class="checkout-muted">Tanggal Mulai</span>
                <strong>{{ $rental->tanggal_mulai->format('d-m-Y') }}</strong>
            </div>
            <div class="checkout-date">
                <span class="checkout-muted">Tanggal Kembali</span>
                <strong>{{ $rental->tanggal_kembali_rencana->format('d-m-Y') }}</strong>
            </div>
        </div>

        <h3>Daftar Perlengkapan</h3>
        <div class="checkout-table-wrap">
            <table class="checkout-table">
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
                            <td><strong>{{ $detail->perlengkapan->nama }}</strong></td>
                            <td>{{ $detail->jumlah }}</td>
                            <td>Rp{{ number_format((float)$detail->tarif_harian,0,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="checkout-total">
            <span>Total Biaya</span>
            <strong>Rp{{ number_format((float)$rental->total_biaya,0,',','.') }}</strong>
        </div>
    </section>

    {{-- PEMBAYARAN --}}
    <section class="checkout-card">
        <h2>02. Metode Pembayaran</h2>
        <p class="checkout-muted">Pilih metode pembayaran yang ingin kamu gunakan.</p>

        <form action="{{ route('payments.customer.store',$rental) }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="checkout-group">
                <label for="payment_method_id">Pilih Metode Pembayaran</label>
                <select name="payment_method_id" id="payment_method_id" required>
                    <option value="">Pilih metode pembayaran</option>
                    @foreach ($paymentMethods as $method)
                        <option value="{{ $method->id }}"
                            data-method="{{ strtolower($method->name) }}"
                            {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>
                            {{ $method->name }}
                        </option>
                    @endforeach
                </select>
                @error('payment_method_id')
                    <small class="checkout-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- BCA --}}
            <div id="bca-info" class="checkout-method" hidden>
                <h3>Transfer Bank BCA</h3>
                <p><strong>Nomor Rekening:</strong> 1234567890</p>
                <p><strong>Atas Nama:</strong> CAMPRENT DEMO</p>
                <p><strong>Jumlah Transfer:</strong> Rp{{ number_format((float)$rental->total_biaya,0,',','.') }}</p>
                <p class="checkout-warning">Informasi rekening hanya untuk simulasi tugas. Jangan melakukan transfer sungguhan.</p>
            </div>

            {{-- QRIS --}}
            <div id="qris-info" class="checkout-method" hidden>
                <h3>Pembayaran QRIS</h3>
                <div class="checkout-qris">
                    <h2>QRIS DEMO</h2>
                    <p>SIMULASI PEMBAYARAN</p>
                    <p>BUKAN QRIS AKTIF</p>
                    <strong>Rp{{ number_format((float)$rental->total_biaya,0,',','.') }}</strong>
                </div>
                <p class="checkout-warning">QRIS ini hanya simulasi dan tidak dapat digunakan untuk pembayaran.</p>
            </div>

            {{-- TUNAI --}}
            <div id="cash-info" class="checkout-method" hidden>
                <h3>Pembayaran Tunai</h3>
                <p>Silakan lakukan pembayaran langsung kepada Admin saat pengambilan perlengkapan.</p>
                <strong>Jumlah: Rp{{ number_format((float)$rental->total_biaya,0,',','.') }}</strong>
            </div>

            {{-- BUKTI PEMBAYARAN --}}
            <div class="checkout-group" id="proof-group" hidden>
                <label for="proof_path">Bukti Pembayaran</label>
                <input type="file" name="proof_path" id="proof_path"
                       accept=".jpg,.jpeg,.png,.pdf">
                <small class="checkout-muted">
                    Wajib untuk Transfer dan QRIS. Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                </small>
                @error('proof_path')
                    <small class="checkout-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="checkout-actions">
                <a href="{{ route('rentals.index') }}" class="checkout-cancel">Batal</a>
                <button type="submit" class="checkout-btn">Lanjutkan Pembayaran →</button>
            </div>
        </form>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('payment_method_id');
    const proof = document.getElementById('proof_path');

    const panels = {
        bca: document.getElementById('bca-info'),
        qris: document.getElementById('qris-info'),
        tunai: document.getElementById('cash-info'),
        upload: document.getElementById('proof-group')
    };

    function updatePaymentInfo() {
        const method = select.options[select.selectedIndex]?.dataset.method || '';

        Object.values(panels).forEach(panel => panel.hidden = true);
        proof.required = false;

        if (method.includes('transfer') || method.includes('bca')) {
            panels.bca.hidden = false;
            panels.upload.hidden = false;
            proof.required = true;
        } else if (method.includes('qris')) {
            panels.qris.hidden = false;
            panels.upload.hidden = false;
            proof.required = true;
        } else if (method.includes('tunai')) {
            panels.tunai.hidden = false;
        }
    }

    select.addEventListener('change', updatePaymentInfo);
    updatePaymentInfo();
});
</script>

@endsection
