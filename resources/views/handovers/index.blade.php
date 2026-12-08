@extends('app')

@section('title', 'Serah Terima Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Serah Terima Alat (Handover)</h1>
        <p class="page-description">Catat dan pantau penyerahan perlengkapan camping kepada penyewa.</p>
    </div>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Riwayat Serah Terima</h2>
            <a href="{{ route('handovers.create') }}" class="btn" style="text-decoration: none;">
                + Catat Serah Terima
            </a>
        </div>

        @if (session('success'))
            <p role="status"
                style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('error') }}
            </p>
        @endif

        <form method="GET" action="{{ route('handovers.index') }}"
            style="margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <input name="search" value="{{ $search }}" placeholder="Cari ID Penyewaan (Rental ID)..."
                style="max-width: 320px; margin: 0;">
            <button type="submit" class="btn" style="margin: 0;">Cari</button>
            @if ($search)
                <a href="{{ route('handovers.index') }}" style="margin-left: 4px;">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px;">ID Handover</th>
                        <th scope="col" style="padding: 14px;">ID Penyewaan</th>
                        <th scope="col" style="padding: 14px;">Waktu Serah Terima</th>
                        <th scope="col" style="padding: 14px;">Cek Identitas</th>
                        <th scope="col" style="padding: 14px;">Petugas Admin</th>
                        <th scope="col" style="padding: 14px;">Total Unit</th>
                        <th scope="col" style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($handovers as $handover)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px; font-weight: 600;">
                                #HO-{{ str_pad($handover->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td style="padding: 14px;">Rental #{{ $handover->rental_id }}</td>
                            <td style="padding: 14px;">{{ $handover->handed_over_at->format('d M Y, H:i') }}</td>
                            <td style="padding: 14px;">
                                @if ($handover->identity_checked_at)
                                    <span style="color: #166534; font-weight: 600;">
                                        Terverifikasi ({{ $handover->identity_checked_at->format('H:i') }})
                                    </span>
                                @else
                                    <span style="color: #b45309;">Belum Dicek</span>
                                @endif
                            </td>
                            <td style="padding: 14px;">{{ $handover->admin->name ?? '—' }}</td>
                            <td style="padding: 14px;">{{ $handover->details->sum('quantity') }} unit</td>
                            <td style="padding: 14px; white-space: nowrap;">
                                <a href="{{ route('handovers.show', $handover->id) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 24px; text-align: center;">
                                Belum ada data serah terima alat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $handovers->links() }}
        </div>
    </div>
@endsection
