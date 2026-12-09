@extends('app')

@section('title', 'Daftar Pengembalian')

@section('content')
    <div class="return-create return-list">
        <header class="return-create__header return-list__header">
            <div>
                <h1>Daftar Pengembalian Alat</h1>
                <p>Riwayat pengembalian alat yang sudah dicatat.</p>
            </div>

            @if (auth()->user()->role?->name === 'petugas')
                <a href="{{ route('rental-returns.create') }}" class="return-create__button">
                    <span class="return-list__plus" aria-hidden="true">+</span>
                    Catat Pengembalian
                </a>
            @endif
        </header>

        <div class="return-create__card">
            <div class="return-create__table-wrap"
                 role="region"
                 aria-label="Daftar pengembalian alat"
                 tabindex="0">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Sewa</th>
                            <th scope="col">Penyewa</th>
                            <th scope="col">Tanggal Kembali</th>
                            <th scope="col">Keterlambatan</th>
                            <th scope="col">Total Denda</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($returns as $return)
                            <tr>
                                <th scope="row">#{{ $return->id }}</th>
                                <td>Sewa #{{ $return->rental_id }}</td>
                                <td>{{ $return->rental?->user?->name ?? '-' }}</td>
                                <td>{{ $return->returned_at->format('d M Y') }}</td>
                                <td>{{ $return->days_late }} hari</td>
                                <td>Rp {{ number_format((float) $return->total_fee, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('rental-returns.show', $return) }}"
                                       class="return-create__back"
                                       aria-label="Lihat detail pengembalian #{{ $return->id }}">
                                        Detail →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="return-list__empty">
                                    Belum ada data pengembalian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($returns->hasPages())
                <div class="return-list__pagination">
                    {{ $returns->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
