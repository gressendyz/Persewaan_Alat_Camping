@extends('app')

@section('title', 'Laporan Alat Terlaris')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Laporan Alat Paling Sering Disewa</h1>
        <p class="page-description">
            Rekap dari sewa yang sedang berjalan atau sudah selesai.
        </p>
    </div>

    <div class="card">
        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('admin.reports.top-equipment') }}"
            style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; margin-bottom: 20px;">
            <div>
                <label for="dari" style="display: block; font-weight: 600; margin-bottom: 6px;">
                    Tanggal mulai sewa dari
                </label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}">
            </div>
            <div>
                <label for="sampai" style="display: block; font-weight: 600; margin-bottom: 6px;">
                    Sampai
                </label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}">
            </div>
            <button type="submit" class="btn">Tampilkan</button>
            @if ($dari || $sampai)
                <a href="{{ route('admin.reports.top-equipment') }}">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">No</th>
                        <th style="padding: 14px;">Kode</th>
                        <th style="padding: 14px;">Nama alat</th>
                        <th style="padding: 14px;">Kategori</th>
                        <th style="padding: 14px;">Berapa kali disewa</th>
                        <th style="padding: 14px;">Total unit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $baris)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $loop->iteration }}</td>
                            <td style="padding: 14px;">{{ $baris->kode }}</td>
                            <td style="padding: 14px;">{{ $baris->nama }}</td>
                            <td style="padding: 14px;">{{ $baris->kategori }}</td>
                            <td style="padding: 14px;">{{ $baris->kali_disewa }}</td>
                            <td style="padding: 14px; font-weight: 600;">{{ $baris->total_unit }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 14px; text-align: center;">
                                Belum ada data sewa untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
