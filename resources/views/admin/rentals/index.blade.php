@extends('app')

@section('title', 'Peninjauan Pengajuan Sewa')

@section('content')
    <h1>Peninjauan Pengajuan Sewa</h1>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @error('keputusan')
        <p role="alert">{{ $message }}</p>
    @enderror

    @forelse ($rentals as $rental)
        <article class="card">
            <h2>Pengajuan #{{ $rental->id }}</h2>
            <p>Penyewa: {{ $rental->user->email }}</p>
            <p>
                {{ $rental->tanggal_mulai->format('d/m/Y') }}
                –
                {{ $rental->tanggal_kembali_rencana->format('d/m/Y') }}
            </p>
            <ul>
                @foreach ($rental->details as $detail)
                    <li>{{ $detail->perlengkapan->nama }} × {{ $detail->jumlah }}</li>
                @endforeach
            </ul>
            <p>Total: Rp{{ number_format($rental->total_biaya, 2, ',', '.') }}</p>
            <form method="POST" action="{{ route('admin.rentals.decision', $rental) }}">
                @csrf
                @method('PATCH')

                <button type="submit" name="keputusan" value="disetujui">Setujui</button>
                <button type="submit" name="keputusan" value="ditolak">Tolak</button>
            </form>
        </article>
    @empty
        <p>Tidak ada pengajuan yang menunggu peninjauan.</p>
    @endforelse

    {{ $rentals->links() }}
@endsection
