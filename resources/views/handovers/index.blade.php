@extends('app')

@section('title', 'Serah Terima Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Transaksi Serah Terima Alat</h1>
        <p class="page-description">Riwayat penyerahan alat kepada penyewa.</p>
    </div>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Daftar Serah Terima (Handover)</h2>
            <a href="{{ route('handovers.create') }}" class="btn" style="text-decoration: none;">
                + Catat Serah Terima
            </a>
        </div>

        @if (session('success'))
            <p role="status"
                style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
                {{ session('success') }}
            </p>
        @endif
        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
                {{ session('error') }}
            </p>
        @endif

        {{-- Kolom pencarian --}}
        <form method="GET" action="{{ route('handovers.index') }}" class="inline-form"
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari ID Penyewaan (Rental ID)..."
                style="width: 300px; max-width: 100%; margin: 0; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            <button type="submit" class="btn" style="margin: 0;">Cari</button>
            @if ($search)
                <a href="{{ route('handovers.index') }}"
                    style="padding: 9px 4px; font-size: 14px; color: #6b7280;">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px; white-space: nowrap;">ID Handover</th>
                        <th style="padding: 14px; white-space: nowrap;">ID Penyewaan</th>
                        <th style="padding: 14px;">Waktu Serah Terima</th>
                        <th style="padding: 14px;">Cek Identitas</th>
                        <th style="padding: 14px;">Petugas</th>
                        <th style="padding: 14px; text-align: center;">Total Unit</th>
                        <th style="padding: 14px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($handovers as $handover)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px; font-weight: 600; white-space: nowrap;">
                                #HO-{{ str_pad($handover->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td style="padding: 14px; white-space: nowrap;">Rental #{{ $handover->rental_id }}</td>
                            <td style="padding: 14px; white-space: nowrap;">
                                {{ $handover->handed_over_at->format('d M Y, H:i') }}
                            </td>
                            <td style="padding: 14px;">
                                @if ($handover->identity_checked_at)
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; white-space: nowrap; background: #dcfce7; color: #166534;">
                                        Terverifikasi ({{ $handover->identity_checked_at->format('H:i') }})
                                    </span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; white-space: nowrap; background: #fef3c7; color: #92400e;">
                                        Belum Dicek
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 14px;">{{ $handover->admin->name ?? '-' }}</td>
                            <td style="padding: 14px; text-align: center; font-weight: 600;">
                                {{ $handover->details->sum('quantity') }} unit
                            </td>
                            <td style="padding: 14px; text-align: right; white-space: nowrap;">
                                <a href="{{ route('handovers.show', $handover->id) }}"
                                    style="display: inline-block; padding: 7px 14px; border: 1px solid #2f6f4f; border-radius: 6px; background: #fff; color: #1f4d36; font-size: 13px; font-weight: 600; text-decoration: none;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 32px; text-align: center; color: #6b7280;">
                                Belum ada data serah terima alat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $handovers->links() }}</div>
    </div>
@endsection
