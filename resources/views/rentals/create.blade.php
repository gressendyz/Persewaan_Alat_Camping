@extends('app')

@section('title', 'Pengajuan Sewa')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Pengajuan Sewa</h1>
    </div>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div role="alert">
            <p>Periksa kembali pengajuanmu.</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<div class="card">
    <form method="GET" action="{{ route('rentals.create') }}">
        <label for="tanggal_mulai">Tanggal mulai</label>
        <input id="tanggal_mulai" name="tanggal_mulai" type="date"
               value="{{ old('tanggal_mulai', $tanggal['tanggal_mulai'] ?? '') }}" required>

        <label for="tanggal_kembali_rencana">Tanggal kembali</label>
        <input id="tanggal_kembali_rencana" name="tanggal_kembali_rencana" type="date"
               value="{{ old('tanggal_kembali_rencana', $tanggal['tanggal_kembali_rencana'] ?? '') }}" required>

        <button type="submit">Cek Ketersediaan</button>
    </form>

    @if ($perlengkapans->isEmpty())
        <p>Belum ada perlengkapan aktif.</p>
    @elseif (isset($tanggal['tanggal_mulai'], $tanggal['tanggal_kembali_rencana']))
        <h2>Pilih Perlengkapan</h2>
        <p>Hasil cek tanggal {{ $tanggal['tanggal_mulai'] }} sampai {{ $tanggal['tanggal_kembali_rencana'] }}.</p>

        <form method="POST" action="{{ route('rentals.store') }}">
            @csrf
            <input type="hidden" name="tanggal_mulai" value="{{ $tanggal['tanggal_mulai'] }}">
            <input type="hidden" name="tanggal_kembali_rencana" value="{{ $tanggal['tanggal_kembali_rencana'] }}">

            <table>
                <thead>
                    <tr>
                        <th scope="col">Perlengkapan</th>
                        <th scope="col">Tarif per hari</th>
                        <th scope="col">Tersedia pada tanggal pilihan</th>
                        <th scope="col">Jumlah sewa</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($perlengkapans as $alat)
                        @php($sisa = $sisaPerAlat[$alat->id])

                        <tr>
                            <th scope="row">{{ $alat->nama }}</th>
                            <td>Rp{{ number_format($alat->tarif_harian, 2, ',', '.') }}</td>
                            <td>{{ $sisa > 0 ? $sisa . ' unit' : 'Penuh' }}</td>
                            <td>
                                @if ($sisa > 0)
                                    <input type="number" name="jumlah[{{ $alat->id }}]"
                                           min="0" max="{{ $sisa }}" step="1"
                                           value="{{ min($sisa, (int) old('jumlah.' . $alat->id, 0)) }}"
                                           aria-label="Jumlah sewa {{ $alat->nama }}">
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <button type="submit" @disabled(max($sisaPerAlat) === 0)>Ajukan Sewa</button>
        </form>
    @endif

    <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
</div>
@endsection
