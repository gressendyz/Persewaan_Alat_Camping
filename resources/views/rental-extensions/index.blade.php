@extends('app')

@section('title', 'Riwayat Perpanjangan')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Riwayat Perpanjangan Sewa</h1>
        <p class="page-description">Pengajuan perpanjangan yang pernah Anda buat.</p>
    </div>

    <div class="card">
        @if (session('status'))
            <p style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('status') }}
            </p>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Pengajuan Saya</h2>
            <a href="{{ route('rental-extensions.create') }}" class="btn" style="text-decoration: none;">
                + Ajukan Perpanjangan
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">Sewa</th>
                        <th style="padding: 14px;">Batas lama</th>
                        <th style="padding: 14px;">Batas baru</th>
                        <th style="padding: 14px;">Tambahan</th>
                        <th style="padding: 14px;">Biaya</th>
                        <th style="padding: 14px;">Pembayaran</th>
                        <th style="padding: 14px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extensions as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">Sewa #{{ $item->rental_id }}</td>
                            <td style="padding: 14px;">{{ $item->old_end_date->format('d M Y') }}</td>
                            <td style="padding: 14px;">{{ $item->new_end_date->format('d M Y') }}</td>
                            <td style="padding: 14px;">{{ $item->extra_days }} hari</td>
                            <td style="padding: 14px;">
                                Rp {{ number_format((float) $item->extra_fee, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px;">{{ $item->paymentMethod->name ?? '-' }}</td>
                            <td
                                style="padding: 14px; font-weight: 600;
                                color: {{ $item->status === 'disetujui' ? '#166534' : ($item->status === 'ditolak' ? '#991b1b' : '#92400e') }};">
                                {{ ucfirst($item->status) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 14px; text-align: center;">
                                Belum ada pengajuan perpanjangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $extensions->links() }}</div>
    </div>
@endsection
