@extends('app')

@section('title', 'Laporan Alat Terlaris')

@section('content')
    @php
        // Nilai terbesar dipakai sebagai 100% untuk batang perbandingan
        $maks = max(1, (int) $laporan->max('total_unit'));
    @endphp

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

        {{-- Filter tanggal --}}
        <form method="GET" action="{{ route('admin.reports.top-equipment') }}" class="inline-form"
            style="display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; margin: 0 0 20px 0; padding: 16px; background: #f6f3ea; border-radius: 10px; box-shadow: none; max-width: 100%;">
            <div>
                <label for="dari" style="display: block; font-weight: 600; font-size: 14px; margin: 0 0 6px 0;">
                    Tanggal mulai sewa dari
                </label>
                <input id="dari" type="date" name="dari" value="{{ $dari }}"
                    style="width: auto; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff;">
            </div>
            <div>
                <label for="sampai" style="display: block; font-weight: 600; font-size: 14px; margin: 0 0 6px 0;">
                    Sampai
                </label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai }}"
                    style="width: auto; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px; background: #fff;">
            </div>
            <button type="submit" class="btn" style="margin: 0;">Tampilkan</button>
            @if ($dari || $sampai)
                <a href="{{ route('admin.reports.top-equipment') }}"
                    style="padding: 9px 4px; font-size: 14px; color: #6b7280;">Reset</a>
            @endif
        </form>

        @if ($laporan->isNotEmpty())
            <p style="margin: 0 0 12px 0; color: #6b7280; font-size: 14px;">
                Menampilkan {{ $laporan->count() }} alat, diurutkan dari total unit terbanyak.
            </p>
        @endif

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px; width: 60px;">No</th>
                        <th style="padding: 14px; white-space: nowrap;">Kode</th>
                        <th style="padding: 14px;">Nama alat</th>
                        <th style="padding: 14px;">Kategori</th>
                        <th style="padding: 14px; text-align: center;">Berapa kali disewa</th>
                        <th style="padding: 14px; min-width: 160px;">Total unit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $baris)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">
                                <span
                                    style="display: inline-block; min-width: 28px; text-align: center; padding: 3px 0; border-radius: 999px; font-size: 13px; font-weight: 700; background: {{ $loop->first ? '#dcfce7' : '#f3f4f6' }}; color: {{ $loop->first ? '#166534' : '#374151' }};">
                                    {{ $loop->iteration }}
                                </span>
                            </td>
                            <td style="padding: 14px; font-weight: 600; white-space: nowrap;">{{ $baris->kode }}</td>
                            <td style="padding: 14px; font-weight: 600; color: #1f4d36;">{{ $baris->nama }}</td>
                            <td style="padding: 14px; color: #4b5563;">{{ $baris->kategori }}</td>
                            <td style="padding: 14px; text-align: center;">{{ $baris->kali_disewa }}×</td>
                            <td style="padding: 14px;">
                                <strong>{{ $baris->total_unit }}</strong> unit
                                <div style="background: #e8f1eb; border-radius: 999px; height: 8px; margin-top: 6px;">
                                    <div
                                        style="width: {{ round(((int) $baris->total_unit / $maks) * 100) }}%; background: #2f6f4f; height: 8px; border-radius: 999px;">
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 32px; text-align: center; color: #6b7280;">
                                Belum ada data sewa untuk periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
