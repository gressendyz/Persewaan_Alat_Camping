@extends('app')

@section('title', 'Peninjauan Pengajuan Sewa')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Peninjauan Pengajuan Sewa</h1>
        <p class="page-description">Setujui atau tolak pengajuan sewa yang dikirim penyewa.</p>
    </div>

    @if (session('status'))
        <p role="status"
            style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
            {{ session('status') }}
        </p>
    @endif

    @error('keputusan')
        <p role="alert"
            style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
            {{ $message }}
        </p>
    @enderror

    <div class="card">
        <h2 style="margin: 0 0 20px 0; color: #1f4d36;">Pengajuan Menunggu Peninjauan</h2>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px; white-space: nowrap;">No.</th>
                        <th scope="col" style="padding: 14px;">Penyewa</th>
                        <th scope="col" style="padding: 14px; white-space: nowrap;">Periode Sewa</th>
                        <th scope="col" style="padding: 14px;">Alat yang Disewa</th>
                        <th scope="col" style="padding: 14px; text-align: right; white-space: nowrap;">Total Biaya</th>
                        <th scope="col" style="padding: 14px; text-align: right;">Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rentals as $rental)
                        <tr style="border-bottom: 1px solid #e5e7eb; vertical-align: top;">
                            <td style="padding: 14px; font-weight: 600; white-space: nowrap;">#{{ $rental->id }}</td>
                            <td style="padding: 14px;">
                                <strong style="color: #1f4d36;">{{ $rental->user->name ?? '-' }}</strong><br>
                                <small style="color: #6b7280;">{{ $rental->user->email }}</small>
                            </td>
                            <td style="padding: 14px; white-space: nowrap;">
                                {{ $rental->tanggal_mulai->format('d/m/Y') }}
                                –
                                {{ $rental->tanggal_kembali_rencana->format('d/m/Y') }}
                            </td>
                            <td style="padding: 14px;">
                                <ul style="margin: 0; padding-left: 18px;">
                                    @foreach ($rental->details as $detail)
                                        <li>{{ $detail->perlengkapan->nama }} × {{ $detail->jumlah }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td style="padding: 14px; text-align: right; white-space: nowrap; font-weight: 600;">
                                Rp {{ number_format($rental->total_biaya, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px; text-align: right; white-space: nowrap;">
                                <form method="POST" action="{{ route('admin.rentals.decision', $rental) }}"
                                    class="inline-form"
                                    style="display: inline; margin: 0; padding: 0; background: none; box-shadow: none; max-width: none;">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" name="keputusan" value="disetujui"
                                        style="margin: 0; background: #2f6f4f; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                        Setujui
                                    </button>
                                    <button type="submit" name="keputusan" value="ditolak"
                                        onclick="return confirm('Tolak pengajuan ini?')"
                                        style="margin: 0 0 0 6px; background: #fff; color: #b91c1c; border: 1px solid #b91c1c; border-radius: 6px; padding: 7px 14px; font-size: 13px; font-weight: 600; cursor: pointer;">
                                        Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 32px; text-align: center; color: #6b7280;">
                                Tidak ada pengajuan yang menunggu peninjauan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $rentals->links() }}</div>
    </div>
@endsection
