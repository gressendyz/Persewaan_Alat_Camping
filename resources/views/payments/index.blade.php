@extends('app')

@section('title', 'Data Pembayaran')

@section('content')
    @php
        // Label dan warna untuk tiap status pembayaran
        $badges = [
            'menunggu_verifikasi' => ['Menunggu Verifikasi', '#fef3c7', '#92400e'],
            'menunggu_pembayaran' => ['Menunggu Pembayaran', '#dbeafe', '#1e40af'],
            'terverifikasi' => ['Terverifikasi', '#dcfce7', '#166534'],
            'ditolak' => ['Ditolak', '#fee2e2', '#991b1b'],
        ];
    @endphp

    <div class="dashboard-header">
        <h1 class="page-title">Data Pembayaran</h1>
        <p class="page-description">Kelola dan verifikasi pembayaran penyewaan alat camping.</p>
    </div>

    @if (session('success'))
        <p style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
            {{ session('error') }}
        </p>
    @endif

    <div class="card">
        <h2 style="margin: 0 0 20px 0; color: #1f4d36;">Daftar Pembayaran</h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">No</th>
                        <th style="padding: 14px;">Penyewa</th>
                        <th style="padding: 14px;">Metode</th>
                        <th style="padding: 14px; text-align: right;">Nominal</th>
                        <th style="padding: 14px;">Tanggal Pembayaran</th>
                        <th style="padding: 14px;">Status</th>
                        <th style="padding: 14px;">Dicatat Oleh</th>
                        <th style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            [$label, $bg, $fg] = $badges[$payment->status] ?? [
                                $payment->status ?? '-',
                                '#e5e7eb',
                                '#374151',
                            ];
                        @endphp

                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">
                                {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}
                            </td>
                            <td style="padding: 14px;">{{ $payment->rental?->user?->name ?? '-' }}</td>
                            <td style="padding: 14px;">{{ $payment->paymentMethod?->name ?? '-' }}</td>
                            <td style="padding: 14px; text-align: right; white-space: nowrap; font-weight: 600;">
                                Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px; white-space: nowrap;">
                                {{ $payment->paid_at?->format('d-m-Y H:i') ?? '-' }}
                            </td>
                            <td style="padding: 14px;">
                                <span
                                    style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; white-space: nowrap; background: {{ $bg }}; color: {{ $fg }};">
                                    {{ $label }}
                                </span>
                            </td>
                            <td style="padding: 14px;">{{ $payment->recorder?->name ?? '-' }}</td>
                            <td style="padding: 14px;">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-small"
                                    style="text-decoration: none;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 14px; text-align: center;">
                                Belum ada data pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $payments->links() }}</div>
    </div>
@endsection
