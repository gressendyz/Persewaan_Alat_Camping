@extends('app')

@section('title', 'Pengajuan Saya')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Pengajuan Saya</h1>
    </div>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <div class="card">
        <a class="btn" href="{{ route('rentals.create') }}">Buat Pengajuan</a>

        @if ($rentals->isEmpty())
            <p>Kamu belum punya pengajuan sewa.</p>
        @else
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">No. Pengajuan</th>
                            <th scope="col">Tanggal Mulai</th>
                            <th scope="col">Rencana Kembali</th>
                            <th scope="col">Total Biaya</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rentals as $rental)
                            <tr>
                                <th scope="row">#{{ $rental->id }}</th>
                                <td>{{ $rental->tanggal_mulai->format('d/m/Y') }}</td>
                                <td>{{ $rental->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                                <td>Rp{{ number_format($rental->total_biaya, 2, ',', '.') }}</td>
                                <td>{{ ucfirst($rental->status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $rentals->links() }}
        @endif

        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>
@endsection
