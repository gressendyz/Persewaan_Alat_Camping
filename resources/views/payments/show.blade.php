@extends('app')

@section('title', 'Detail Pembayaran')

@section('content')
    @php
        // Label dan warna untuk tiap status pembayaran
        $badges = [
            'menunggu_verifikasi' => ['Menunggu Verifikasi', '#fef3c7', '#92400e'],
            'menunggu_pembayaran' => ['Menunggu Pembayaran', '#dbeafe', '#1e40af'],
            'terverifikasi' => ['Terverifikasi', '#dcfce7', '#166534'],
            'ditolak' => ['Ditolak', '#fee2e2', '#991b1b'],
        ];
        [$label, $bg, $fg] = $badges[$payment->status] ?? [
            str_replace('_', ' ', ucfirst((string) $payment->status)),
            '#e5e7eb',
            '#374151',
        ];

        $kolomLabel = 'padding: 12px 14px; width: 240px; color: #4b5563; font-weight: 600; vertical-align: top;';
        $kolomNilai = 'padding: 12px 14px;';
    @endphp

    <div class="dashboard-header">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px;">
            <div>
                <h1 class="page-title">Detail Pembayaran</h1>
                <p class="page-description">Informasi lengkap transaksi pembayaran sewa.</p>
            </div>
            <a href="{{ route('admin.payments.index') }}"
                style="display: inline-block; padding: 9px 18px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>

    @if (session('success'))
        <p style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
            @foreach ($errors->all() as $error)
                <p style="margin: 0;">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card" style="margin-bottom: 20px;">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
            <h2 style="margin: 0; color: #1f4d36;">Pembayaran #{{ $payment->id }}</h2>
            <span
                style="display: inline-block; padding: 5px 14px; border-radius: 999px; font-size: 14px; font-weight: 600; background: {{ $bg }}; color: {{ $fg }};">
                {{ $label }}
            </span>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <tbody>
                    {{-- Kelompok 1: transaksi --}}
                    <tr style="background: #f6f3ea;">
                        <th colspan="2" style="padding: 12px 14px; color: #1f4d36;">Transaksi</th>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">ID Penyewaan</td>
                        <td style="{{ $kolomNilai }}">#{{ $payment->rental_id }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Nama Penyewa</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->rental->user->name ?? '-' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Metode Pembayaran</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->paymentMethod->name ?? '-' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Nominal Pembayaran</td>
                        <td style="{{ $kolomNilai }} font-size: 18px; font-weight: 700; color: #1f4d36;">
                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                        </td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Tanggal Pembayaran</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->paid_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>

                    {{-- Kelompok 2: pihak terkait --}}
                    <tr style="background: #f6f3ea;">
                        <th colspan="2" style="padding: 12px 14px; color: #1f4d36;">Pihak Terkait</th>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Dikirim Oleh</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->submitter->name ?? '-' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Dicatat Oleh</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->recorder->name ?? '-' }}</td>
                    </tr>

                    {{-- Kelompok 3: verifikasi dan bukti --}}
                    <tr style="background: #f6f3ea;">
                        <th colspan="2" style="padding: 12px 14px; color: #1f4d36;">Verifikasi dan Bukti</th>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Diverifikasi Oleh</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->verifier->name ?? '-' }}</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="{{ $kolomLabel }}">Waktu Verifikasi</td>
                        <td style="{{ $kolomNilai }}">{{ $payment->verified_at?->format('d-m-Y H:i') ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="{{ $kolomLabel }}">Bukti Pembayaran</td>
                        <td style="{{ $kolomNilai }}">
                            @if ($payment->proof_path)
                                <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank"
                                    rel="noopener noreferrer"
                                    style="display: inline-block; padding: 7px 14px; border: 1px solid #2f6f4f; border-radius: 6px; background: #fff; color: #1f4d36; font-size: 13px; font-weight: 600; text-decoration: none;">
                                    Lihat Bukti Pembayaran
                                </a>
                            @else
                                <span style="color: #6b7280;">Tidak ada bukti pembayaran</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    @if (in_array($payment->status, ['menunggu_verifikasi', 'menunggu_pembayaran']))
        <div class="card">
            <h2 style="margin: 0 0 6px 0; color: #1f4d36;">Tindakan Admin</h2>
            <p style="margin: 0 0 16px 0; color: #6b7280; font-size: 14px;">
                Periksa data di atas sebelum memutuskan.
            </p>

            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                <form action="{{ route('admin.payments.verify', $payment) }}" method="POST" class="inline-form"
                    style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: none;">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn" style="margin: 0;">
                        @if (strtolower($payment->paymentMethod->name ?? '') === 'tunai')
                            Konfirmasi Penerimaan Tunai
                        @else
                            Verifikasi Pembayaran
                        @endif
                    </button>
                </form>

                <form action="{{ route('admin.payments.reject', $payment) }}" method="POST" class="inline-form"
                    onsubmit="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
                    style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: none;">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        style="margin: 0; background: #fff; color: #b91c1c; border: 1px solid #b91c1c; border-radius: 8px; padding: 9px 20px; font-size: 14px; font-weight: 600; cursor: pointer;">
                        Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>
    @endif
@endsection
