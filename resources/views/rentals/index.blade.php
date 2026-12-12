@extends('app')

@section('title', 'Pengajuan Saya')

@section('content')

<style>
    .my-rentals {
        max-width: 1100px;
        margin: auto;
        padding: 40px 25px 65px;
        color: #344b3c;
    }

    .my-rentals h1 {
        margin: 8px 0;
        color: #174d38;
        font-size: 32px;
    }

    .rentals-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .rentals-header p {
        margin: 5px 0;
        color: #89928b;
        font-size: 13px;
    }

    .rentals-card {
        padding: 25px;
        background: #fff;
        border: 1px solid #e5ece5;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(23, 77, 56, .05);
    }

    .rentals-btn {
        display: inline-block;
        padding: 12px 19px;
        border-radius: 8px;
        background: #174d38;
        color: white;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .rentals-btn:hover {
        background: #286b4d;
    }

    .rentals-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .rentals-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .rentals-table th {
        padding: 15px 13px;
        background: #f2f7f1;
        color: #45634e;
        font-size: 12px;
        text-align: left;
        white-space: nowrap;
    }

    .rentals-table td {
        padding: 16px 13px;
        border-bottom: 1px solid #edf0eb;
        color: #58685b;
        font-size: 13px;
        white-space: nowrap;
    }

    .rentals-table tbody tr:hover {
        background: #fafcf9;
    }

    .rental-number {
        color: #174d38;
        font-weight: 800;
    }

    .rental-total {
        color: #286b4d;
        font-weight: 700;
    }

    .rental-status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu_pembayaran {
        background: #fff4df;
        color: #a66b13;
    }

    .status-menunggu_verifikasi {
        background: #eaf1ff;
        color: #4268a5;
    }

    .status-disetujui {
        background: #e7f5eb;
        color: #287044;
    }

    .status-ditolak,
    .status-kedaluwarsa {
        background: #fcecea;
        color: #ad443a;
    }

    .status-default {
        background: #edf0ed;
        color: #58685b;
    }

    .rentals-empty {
        padding: 45px 15px;
        text-align: center;
        background: #f7faf6;
        border-radius: 10px;
    }

    .rentals-empty h3 {
        margin: 0 0 8px;
        color: #174d38;
    }

    .rentals-empty p {
        margin-bottom: 20px;
        color: #89928b;
        font-size: 13px;
    }

    .rentals-back {
        display: inline-block;
        margin-top: 22px;
        color: #286b4d;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .rentals-pagination {
        margin-top: 22px;
        font-size: 13px;
    }

    .rentals-pagination nav {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .rentals-pagination a,
    .rentals-pagination span {
        color: #286b4d;
    }

    .rentals-pagination svg {
        width: 17px;
        height: 17px;
    }

    @media(max-width: 600px) {
        .my-rentals {
            padding: 28px 14px 45px;
        }

        .my-rentals h1 {
            font-size: 26px;
        }

        .rentals-card {
            padding: 17px;
        }

        .rentals-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .rentals-btn {
            text-align: center;
        }
    }
</style>

<div class="my-rentals">

    {{-- HEADER --}}
    <div class="rentals-header">
        <div>
            <span style="color:#89928b;font-size:11px;font-weight:700;letter-spacing:2px">
                CAMPRENT RENTAL
            </span>
            <h1>Pengajuan Saya</h1>
            <p>Pantau seluruh pengajuan penyewaan perlengkapanmu.</p>
        </div>

        <a href="{{ route('rentals.create') }}" class="rentals-btn">
            + Buat Pengajuan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('status'))
        <div style="padding:14px;background:#edf8ef;color:#286b45;border-radius:9px;margin-bottom:18px">
            {{ session('status') }}
        </div>
    @endif

    {{-- DAFTAR PENGAJUAN --}}
    <div class="rentals-card">

        @if ($rentals->isEmpty())

            <div class="rentals-empty">
                <h3>Belum Ada Pengajuan</h3>
                <p>Kamu belum memiliki pengajuan sewa perlengkapan.</p>
                <a href="{{ route('rentals.create') }}" class="rentals-btn">
                   Mulai Pengajuan
                </a>
            </div>

        @else

            <div class="rentals-table-wrap">
                <table class="rentals-table">
                    <thead>
                        <tr>
                            <th>No. Pengajuan</th>
                            <th>Tanggal Mulai</th>
                            <th>Rencana Kembali</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rentals as $rental)
                            @php
                                $status = strtolower($rental->status);
                                $statusClass = in_array($status, [
                                    'menunggu_pembayaran',
                                    'menunggu_verifikasi',
                                    'disetujui',
                                    'ditolak',
                                    'kedaluwarsa'
                                ]) ? 'status-' . $status : 'status-default';

                                $statusLabel = ucfirst(str_replace('_', ' ', $status));
                            @endphp

                            <tr>
                                <td class="rental-number">
                                    #{{ $rental->id }}
                                </td>

                                <td>
                                    {{ $rental->tanggal_mulai->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $rental->tanggal_kembali_rencana->format('d/m/Y') }}
                                </td>

                                <td class="rental-total">
                                    Rp{{ number_format((float) $rental->total_biaya, 0, ',', '.') }}
                                </td>

                                <td>
                                    <span class="rental-status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td>
                                    @if ($rental->status === 'menunggu_pembayaran')
                                        @if (!$rental->expires_at?->isFuture())
                                            <span>Waktu pembayaran habis</span>
                                        @elseif ($rental->payment_id === null)
                                            <a href="{{ route('payments.customer.create', $rental) }}"
                                            class="rentals-btn">
                                                Lanjutkan Pembayaran
                                            </a>
                                        @else
                                            <span>Menunggu konfirmasi tunai</span>
                                        @endif
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="rentals-pagination">
                {{ $rentals->links() }}
            </div>

        @endif

    </div>

    <a href="{{ route('categories.browse') }}" class="rentals-back">
        ← Kembali ke Kategori
    </a>

</div>

@endsection
