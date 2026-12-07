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
        @if ($perlengkapans->isEmpty())
            <p>Belum ada perlengkapan aktif.</p>
        @else
            <form method="POST" action="{{ route('rentals.store') }}">
                @csrf

                <div>
                    <label for="tanggal_mulai">Tanggal mulai</label>
                    <input
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        type="date"
                        value="{{ old('tanggal_mulai') }}"
                        required
                    >
                </div>

                <div>
                    <label for="tanggal_kembali_rencana">Tanggal kembali</label>
                    <input
                        id="tanggal_kembali_rencana"
                        name="tanggal_kembali_rencana"
                        type="date"
                        value="{{ old('tanggal_kembali_rencana') }}"
                        required
                    >
                </div>

                <h2>Pilih Perlengkapan</h2>
                <p>Isi jumlah minimal 1 untuk perlengkapan yang ingin kamu sewa.</p>

                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Perlengkapan</th>
                                <th scope="col">Tarif per hari</th>
                                <th scope="col">Stok saat ini</th>
                                <th scope="col">Jumlah sewa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perlengkapans as $perlengkapan)
                                <tr>
                                    <th scope="row">{{ $perlengkapan->nama }}</th>
                                    <td>
                                        Rp{{ number_format($perlengkapan->tarif_harian, 2, ',', '.') }}
                                    </td>
                                    <td>{{ $perlengkapan->stok_tersedia }}</td>
                                    <td>
                                        @if ($perlengkapan->stok_tersedia > 0)
                                            <input
                                                name="jumlah[{{ $perlengkapan->id }}]"
                                                type="number"
                                                min="0"
                                                max="{{ $perlengkapan->stok_tersedia }}"
                                                step="1"
                                                value="{{ old('jumlah.' . $perlengkapan->id, 0) }}"
                                                aria-label="Jumlah sewa {{ $perlengkapan->nama }}"
                                            >
                                        @else
                                            Stok habis
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <button
                    type="submit"
                    @disabled(!$perlengkapans->contains('stok_tersedia', '>', 0))
                >
                    Ajukan Sewa
                </button>
            </form>
        @endif

        <a href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>
@endsection
