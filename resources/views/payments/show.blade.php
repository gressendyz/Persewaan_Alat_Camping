@extends('app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Detail Pembayaran</h1>
        <p>Informasi lengkap transaksi pembayaran sewa.</p>
    </div>

    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline">
        Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="card">
    <h3>Informasi Pembayaran</h3>

    <div class="detail-list">
        <div class="detail-item">
            <span>ID Pembayaran</span>
            <strong>#{{ $payment->id }}</strong>
        </div>

        <div class="detail-item">
            <span>ID Penyewaan</span>
            <strong>#{{ $payment->rental_id }}</strong>
        </div>

        <div class="detail-item">
            <span>Nama Penyewa</span>
            <strong>{{ $payment->rental->user->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Metode Pembayaran</span>
            <strong>{{ $payment->paymentMethod->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Nominal Pembayaran</span>
            <strong>
                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Status Pembayaran</span>
            <strong>{{ str_replace('_', ' ', ucfirst($payment->status)) }}</strong>
        </div>

        <div class="detail-item">
            <span>Tanggal Pembayaran</span>
            <strong>
                {{ $payment->paid_at?->format('d-m-Y H:i') ?? '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Dikirim Oleh</span>
            <strong>{{ $payment->submitter->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Dicatat Oleh</span>
            <strong>{{ $payment->recorder->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Diverifikasi Oleh</span>
            <strong>{{ $payment->verifier->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Waktu Verifikasi</span>
            <strong>
                {{ $payment->verified_at?->format('d-m-Y H:i') ?? '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Bukti Pembayaran</span>

            @if ($payment->proof_path)
                <a
                    href="{{ asset('storage/' . $payment->proof_path) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Lihat Bukti Pembayaran
                </a>
            @else
                <strong>Tidak ada bukti pembayaran</strong>
            @endif
        </div>
    </div>
</div>

@if (in_array($payment->status, ['menunggu_verifikasi', 'menunggu_pembayaran']))
    <div class="card">
        <h3>Tindakan Admin</h3>

        <div class="form-actions">
            <form
                action="{{ route('admin.payments.verify', $payment) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button type="submit" class="btn">
                    @if (strtolower($payment->paymentMethod->name ?? '') === 'tunai')
                        Konfirmasi Penerimaan Tunai
                    @else
                        Verifikasi Pembayaran
                    @endif
                </button>
            </form>

            <form
                action="{{ route('admin.payments.reject', $payment) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
            >
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-outline">
                    Tolak Pembayaran
                </button>
            </form>
        </div>
    </div>
@endif

<div class="form-actions">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline">
        Kembali ke Daftar Pembayaran
    </a>
</div>
@endsection
