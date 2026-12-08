@extends('app')

@section('title', 'Detail Serah Terima')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Detail Serah Terima #HO-{{ str_pad($handover->id, 4, '0', STR_PAD_LEFT) }}</h1>
        <p class="page-description">Rincian bukti serah terima perlengkapan camping.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Informasi Transaksi</h2>
            <a href="{{ route('handovers.index') }}">← Kembali ke Daftar</a>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; background: #f6f3ea; padding: 16px; border-radius: 8px; margin-bottom: 24px;">
            <div>
                <small style="color: #4b5563; display: block;">ID Penyewaan</small>
                <strong>Rental #{{ $handover->rental_id }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Petugas Admin</small>
                <strong>{{ $handover->admin->name ?? '—' }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Waktu Serah Terima</small>
                <strong>{{ $handover->handed_over_at->format('d M Y, H:i') }}</strong>
            </div>
            <div>
                <small style="color: #4b5563; display: block;">Verifikasi Identitas</small>
                <strong>
                    {{ $handover->identity_checked_at ? 'Terverifikasi (' . $handover->identity_checked_at->format('d M Y, H:i') . ')' : 'Belum Diverifikasi' }}
                </strong>
            </div>
        </div>

        <h3 style="margin: 0 0 12px 0; color: #1f4d36;">Rincian Alat Diserahkan</h3>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px;">Detail Sewa</th>
                        <th scope="col" style="padding: 14px;">Kode & Nama Alat</th>
                        <th scope="col" style="padding: 14px;">Jumlah</th>
                        <th scope="col" style="padding: 14px;">Catatan Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($handover->details as $detail)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">#{{ $detail->rental_detail_id }}</td>
                            <td style="padding: 14px;">
                                {{ $detail->item->kode ?? '' }} - {{ $detail->item->nama ?? 'Alat dihapus' }}
                            </td>
                            <td style="padding: 14px; font-weight: 600;">{{ $detail->quantity }}</td>
                            <td style="padding: 14px;">{{ $detail->condition_note ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
