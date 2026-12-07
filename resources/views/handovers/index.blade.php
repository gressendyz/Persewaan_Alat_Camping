@extends('app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Transaksi Serah Terima Alat (Handover)</h3>
            <a href="{{ route('handovers.create') }}" class="btn btn-primary">+ Catat Serah Terima</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('handovers.index') }}" class="mb-3 d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                placeholder="Cari ID Penyewaan (Rental ID)...">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($search)
                <a href="{{ route('handovers.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID Handover</th>
                        <th>ID Penyewaan</th>
                        <th>Waktu Serah Terima</th>
                        <th>Cek Identitas</th>
                        <th>Petugas Admin</th>
                        <th>Total Unit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($handovers as $handover)
                        <tr>
                            <td class="fw-semibold">#HO-{{ str_pad($handover->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>Rental #{{ $handover->rental_id }}</td>
                            <td>{{ $handover->handed_over_at->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($handover->identity_checked_at)
                                    <span class="badge bg-success">
                                        Terverifikasi ({{ $handover->identity_checked_at->format('H:i') }})
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Dicek</span>
                                @endif
                            </td>
                            <td>{{ $handover->admin->name ?? '-' }}</td>
                            <td>{{ $handover->details->sum('quantity') }} unit</td>
                            <td>
                                <a href="{{ route('handovers.show', $handover->id) }}"
                                    class="btn btn-sm btn-info text-white">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data serah terima alat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $handovers->links() }}
    </div>
@endsection
