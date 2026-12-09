@extends('app')

@section('title', 'Riwayat Perpanjangan')

@section('content')

<style>
    .extension-page {
        max-width: 1100px;
        margin: auto;
        padding: 35px 25px 50px;
        color: #344b3c;
    }

    .extension-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
    }

    .extension-header h1 {
        margin: 0 0 7px;
        color: #174d38;
        font-size: 28px;
    }

    .extension-header p {
        margin: 0;
        color: #89928b;
        font-size: 13px;
    }

    .extension-btn {
        padding: 11px 17px;
        border-radius: 8px;
        background: #174d38;
        color: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .extension-btn:hover {
        background: #286b4d;
    }

    .extension-card {
        padding: 22px;
        border: 1px solid #e5ece5;
        border-radius: 12px;
        background: white;
    }

    .extension-card h2 {
        margin: 0 0 18px;
        color: #174d38;
        font-size: 19px;
    }

    .extension-table-wrap {
        overflow-x: auto;
    }

    .extension-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .extension-table th {
        padding: 13px;
        background: #f2f7f1;
        color: #45634e;
        font-size: 12px;
        text-align: left;
    }

    .extension-table td {
        padding: 14px 13px;
        border-bottom: 1px solid #edf0eb;
        font-size: 13px;
        white-space: nowrap;
    }

    .extension-table tbody tr:last-child td {
        border-bottom: none;
    }

    .extension-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .extension-approved {
        background: #e7f5eb;
        color: #287044;
    }

    .extension-rejected {
        background: #fcecea;
        color: #ad443a;
    }

    .extension-pending {
        background: #fff4df;
        color: #a66b13;
    }

    .extension-other {
        background: #edf0ed;
        color: #58685b;
    }

    .extension-empty {
        padding: 25px 12px;
        border-radius: 8px;
        background: #f7faf6;
        color: #89928b;
        font-size: 13px;
        text-align: center;
    }

    .extension-pagination {
        margin-top: 18px;
        overflow-x: auto;
    }

    .extension-back {
        display: inline-block;
        margin-top: 18px;
        color: #286b4d;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .extension-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border-radius: 8px;
        background: #edf8ef;
        color: #286b45;
        font-size: 13px;
    }

    @media(max-width: 600px) {
        .extension-page {
            padding: 25px 14px 40px;
        }

        .extension-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .extension-header h1 {
            font-size: 24px;
        }

        .extension-card {
            padding: 16px 12px;
        }

        .extension-btn {
            display: inline-block;
        }
    }
</style>

<div class="extension-page">

    {{-- HEADER --}}
    <div class="extension-header">
        <div>
            <h1>Riwayat Perpanjangan Sewa</h1>
            <p>Lihat riwayat pengajuan perpanjangan penyewaanmu.</p>
        </div>

        <a href="{{ route('rental-extensions.create') }}" class="extension-btn">
            + Ajukan Perpanjangan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('status'))
        <div class="extension-alert">
            {{ session('status') }}
        </div>
    @endif

    {{-- RIWAYAT --}}
    <div class="extension-card">

        <h2>Pengajuan Saya</h2>

        @if ($extensions->isEmpty())

            <div class="extension-empty">
                Belum ada pengajuan perpanjangan sewa.
            </div>

        @else

            <div class="extension-table-wrap">
                <table class="extension-table">

                    <thead>
                        <tr>
                            <th>Sewa</th>
                            <th>Batas Lama</th>
                            <th>Batas Baru</th>
                            <th>Tambahan</th>
                            <th>Biaya</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($extensions as $item)

                            @php
                                $status = strtolower($item->status ?? '');

                                $statusClass = match ($status) {
                                    'disetujui' => 'extension-approved',
                                    'ditolak' => 'extension-rejected',
                                    'menunggu_verifikasi',
                                    'menunggu_pembayaran',
                                    'menunggu_persetujuan' => 'extension-pending',
                                    default => 'extension-other',
                                };
                            @endphp

                            <tr>
                                <td><strong>#{{ $item->rental_id }}</strong></td>

                                <td>
                                    {{ $item->old_end_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $item->new_end_date->format('d M Y') }}
                                </td>

                                <td>{{ $item->extra_days }} hari</td>

                                <td>
                                    Rp{{ number_format((float) $item->extra_fee, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->paymentMethod->name ?? '-' }}
                                </td>

                                <td>
                                    <span class="extension-badge {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="extension-pagination">
                {{ $extensions->links() }}
            </div>

        @endif

    </div>

    <a href="{{ route('dashboard') }}" class="extension-back">
        ← Kembali ke Dashboard
    </a>

</div>

@endsection
