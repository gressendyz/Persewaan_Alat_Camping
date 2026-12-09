@extends('app')

@section('title', 'Detail Pengembalian')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Detail Pengembalian #{{ $rentalReturn->id }}</h1>
        <p class="page-description">Rincian pengembalian alat dan denda.</p>
    </div>

    <div class="card">
        @if (session('status'))
            <p style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('status') }}
            </p>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Informasi Pengembalian</h2>
            <a href="{{ route('rental-returns.index') }}">← Kembali ke Daftar</a>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; background: #f6f3ea; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <div>
                <small style="color: #4b5563; display: block;">Sewa</small>
                <strong>Sewa #{{ $rentalReturn->rental_id }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Penyewa</small>
                <strong>{{ $rentalReturn->rental->user->name ?? '-' }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Dicatat oleh</small>
                <strong>{{ $rentalReturn->admin->name ?? '-' }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Tanggal dikembalikan</small>
                <strong>{{ $rentalReturn->returned_at->format('d M Y') }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Keterlambatan</small>
                <strong>{{ $rentalReturn->days_late }} hari</strong>
            </div>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
            <div>
                <small style="color: #4b5563; display: block;">Denda telat</small>
                <strong>Rp {{ number_format((float) $rentalReturn->late_fee, 0, ',', '.') }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Denda rusak/hilang</small>
                <strong>Rp {{ number_format((float) $rentalReturn->damage_fee, 0, ',', '.') }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Total denda</small>
                <strong style="font-size: 20px; color: #1f4d36;">
                    Rp {{ number_format((float) $rentalReturn->total_fee, 0, ',', '.') }}
                </strong>
            </div>
        </div>

        <h3 style="margin: 0 0 12px 0; color: #1f4d36;">Kondisi Alat</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">Alat</th>
                        <th style="padding: 14px;">Baik</th>
                        <th style="padding: 14px;">Rusak</th>
                        <th style="padding: 14px;">Hilang</th>
                        <th style="padding: 14px;">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rentalReturn->details as $detail)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $detail->perlengkapan->nama ?? 'Alat dihapus' }}</td>
                            <td style="padding: 14px;">{{ $detail->qty_good }}</td>
                            <td style="padding: 14px;">{{ $detail->qty_damaged }}</td>
                            <td style="padding: 14px;">{{ $detail->qty_lost }}</td>
                            <td style="padding: 14px;">{{ $detail->note ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($rentalReturn->note)
            <p style="margin-top: 20px;"><strong>Catatan:</strong> {{ $rentalReturn->note }}</p>
        @endif
    </div>
@endsection
