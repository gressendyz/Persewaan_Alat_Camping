@extends('app')

@section('title', 'Persetujuan Perpanjangan')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Persetujuan Perpanjangan Sewa</h1>
        <p class="page-description">Setujui atau tolak pengajuan perpanjangan dari penyewa.</p>
    </div>

    <div class="card">
        @if (session('status'))
            <p style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">Penyewa</th>
                        <th style="padding: 14px;">Sewa</th>
                        <th style="padding: 14px;">Batas lama → baru</th>
                        <th style="padding: 14px;">Biaya</th>
                        <th style="padding: 14px;">Pembayaran</th>
                        <th style="padding: 14px;">Status</th>
                        <th style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($extensions as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $item->requester->name ?? '-' }}</td>
                            <td style="padding: 14px;">#{{ $item->rental_id }}</td>
                            <td style="padding: 14px;">
                                {{ $item->old_end_date->format('d M Y') }}
                                → {{ $item->new_end_date->format('d M Y') }}
                                ({{ $item->extra_days }} hari)
                            </td>
                            <td style="padding: 14px;">
                                Rp {{ number_format((float) $item->extra_fee, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px;">{{ $item->paymentMethod->name ?? '-' }}</td>
                            <td
                                style="padding: 14px; font-weight: 600;
                                color: {{ $item->status === 'disetujui' ? '#166534' : ($item->status === 'ditolak' ? '#991b1b' : '#92400e') }};">
                                {{ ucfirst($item->status) }}
                            </td>
                            <td style="padding: 14px;">
                                @if ($item->status === 'diajukan')
                                    <div style="display: flex; gap: 8px;">
                                        <form method="POST"
                                            action="{{ route('admin.rental-extensions.decision', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="keputusan" value="disetujui">
                                            <button type="submit" class="btn btn-small">Setujui</button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('admin.rental-extensions.decision', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="keputusan" value="ditolak">
                                            <button type="submit" class="btn btn-small"
                                                style="background: #fff; color: #991b1b !important; border: 1px solid #991b1b;">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <small>
                                        Oleh {{ $item->processor->name ?? '-' }}
                                        @if ($item->processed_at)
                                            <br>{{ $item->processed_at->format('d M Y, H:i') }}
                                        @endif
                                    </small>
                                @endif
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
