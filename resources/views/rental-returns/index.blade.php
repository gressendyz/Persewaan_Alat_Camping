@extends('app')

@section('title', 'Daftar Pengembalian')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Daftar Pengembalian Alat</h1>
        <p class="page-description">Riwayat pengembalian alat yang sudah dicatat.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Pengembalian</h2>
            <a href="{{ route('rental-returns.create') }}" class="btn" style="text-decoration: none;">
                + Catat Pengembalian
            </a>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">ID</th>
                        <th style="padding: 14px;">Sewa</th>
                        <th style="padding: 14px;">Penyewa</th>
                        <th style="padding: 14px;">Tanggal kembali</th>
                        <th style="padding: 14px;">Telat</th>
                        <th style="padding: 14px;">Total denda</th>
                        <th style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($returns as $return)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">#{{ $return->id }}</td>
                            <td style="padding: 14px;">Sewa #{{ $return->rental_id }}</td>
                            <td style="padding: 14px;">{{ $return->rental->user->name ?? '-' }}</td>
                            <td style="padding: 14px;">{{ $return->returned_at->format('d M Y') }}</td>
                            <td style="padding: 14px;">{{ $return->days_late }} hari</td>
                            <td style="padding: 14px;">
                                Rp {{ number_format((float) $return->total_fee, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px;">
                                <a href="{{ route('rental-returns.show', $return) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 14px; text-align: center;">
                                Belum ada data pengembalian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $returns->links() }}</div>
    </div>
@endsection
