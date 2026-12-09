@extends('app')

@section('title', 'Data Pembayaran')

@section('content')
<div class="page-header">
    <div>
        <h1>Data Pembayaran</h1>
        <p>Kelola dan verifikasi pembayaran penyewaan alat camping.</p>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Penyewa</th>
                    <th>Metode Pembayaran</th>
                    <th>Nominal</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Dicatat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($payments as $payment)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($payments->currentPage() - 1) * $payments->perPage() }}
                        </td>

                        <td>
                            {{ $payment->rental->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ $payment->paymentMethod->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $payment->paid_at?->format('d-m-Y H:i') ?? '-' }}
                        </td>

                        <td>
                            @if ($payment->status === 'menunggu_verifikasi')
                                <span class="badge bg-warning">
                                    Menunggu Verifikasi
                                </span>
                            @elseif ($payment->status === 'menunggu_pembayaran')
                                <span class="badge bg-warning">
                                    Menunggu Pembayaran
                                </span>
                            @elseif ($payment->status === 'terverifikasi')
                                <span class="badge bg-success">
                                    Terverifikasi
                                </span>
                            @elseif ($payment->status === 'ditolak')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                            @else
                                {{ $payment->status ?? '-' }}
                            @endif
                        </td>

                        <td>
                            {{ $payment->recorder->name ?? '-' }}
                        </td>

                        <td>
                            <a
                                href="{{ route('admin.payments.show', $payment) }}"
                                class="btn btn-small"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $payments->links() }}
    </div>
</div>
@endsection
