@extends('app')

@section('title', 'Ajukan Perpanjangan')

@section('content')

<style>
    .ext-create {
        max-width: 1050px;
        margin: 0 auto;
        padding: 35px 25px 55px;
        color: #344b3c;
    }

    .ext-create * {
        box-sizing: border-box;
    }

    .ext-heading {
        margin-bottom: 28px;
    }

    .ext-heading h1 {
        margin: 0 0 9px;
        color: #174d38;
        font-size: 30px;
        font-weight: 800;
    }

    .ext-heading p {
        margin: 0;
        color: #87928a;
        font-size: 14px;
        line-height: 1.6;
    }

    .ext-card {
        padding: 28px;
        background: #fff;
        border: 1px solid #e8eee9;
        border-radius: 16px;
        box-shadow: 0 8px 28px rgba(27, 65, 43, .06);
    }

    .ext-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 20px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf1ed;
    }

    .ext-card-header h2 {
        margin: 0;
        color: #174d38;
        font-size: 21px;
        font-weight: 750;
    }

    .ext-history-link {
        color: #28734e;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
    }

    .ext-history-link:hover {
        color: #174d38;
        text-decoration: underline;
    }

    .ext-alert {
        padding: 14px 17px;
        margin-bottom: 22px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.6;
    }

    .ext-alert-error {
        background: #fff0ef;
        border: 1px solid #f5d2cf;
        color: #a33d36;
    }

    .ext-alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .ext-empty {
        padding: 35px 20px;
        border-radius: 12px;
        background: #f6f9f6;
        text-align: center;
        color: #77847a;
    }

    .ext-empty strong {
        display: block;
        margin-bottom: 7px;
        color: #315b40;
        font-size: 16px;
    }

    .ext-section {
        margin-bottom: 25px;
    }

    .ext-label {
        display: block;
        margin-bottom: 9px;
        color: #344b3c;
        font-size: 14px;
        font-weight: 700;
    }

    .ext-control {
        width: 100%;
        min-height: 46px;
        padding: 11px 14px;
        border: 1px solid #dce5dc;
        border-radius: 9px;
        background: #fff;
        color: #344b3c;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .ext-control:focus {
        border-color: #43845c;
        box-shadow: 0 0 0 3px rgba(67, 132, 92, .12);
    }

    .ext-select-row {
        display: flex;
        align-items: flex-end;
        gap: 12px;
    }

    .ext-select-row .ext-section {
        flex: 1;
        min-width: 0;
        margin-bottom: 0;
    }

    .ext-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 44px;
        padding: 11px 19px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .ext-btn-primary {
        background: #174d38;
        color: #fff;
    }

    .ext-btn-primary:hover {
        background: #286b4d;
        color: #fff;
    }

    .ext-btn-outline {
        background: #fff;
        border-color: #d7e3d8;
        color: #315b40;
    }

    .ext-btn-outline:hover {
        background: #f2f7f2;
    }

    .ext-rental-info {
        padding: 21px;
        margin: 27px 0;
        border: 1px solid #e5ecdf;
        border-radius: 13px;
        background: #f7faf5;
    }

    .ext-rental-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 7px;
    }

    .ext-rental-top strong {
        color: #174d38;
        font-size: 18px;
    }

    .ext-rental-date {
        color: #78867a;
        font-size: 13px;
    }

    .ext-items {
        list-style: none;
        padding: 0;
        margin: 17px 0;
    }

    .ext-items li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 11px 0;
        border-bottom: 1px solid #e7eee5;
        font-size: 13px;
    }

    .ext-items li:last-child {
        border-bottom: none;
    }

    .ext-item-name {
        color: #405747;
        font-weight: 650;
    }

    .ext-item-price {
        color: #718073;
        text-align: right;
    }

    .ext-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-top: 15px;
        border-top: 1px solid #dce7da;
        color: #315b40;
        font-size: 14px;
        font-weight: 700;
    }

    .ext-total strong {
        color: #174d38;
        font-size: 18px;
    }

    .ext-hint {
        margin: 8px 0 0;
        color: #849087;
        font-size: 12px;
        line-height: 1.6;
    }

    .ext-form-divider {
        height: 1px;
        margin: 28px 0;
        background: #edf1ed;
    }

    .ext-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        padding-top: 8px;
    }

    @media(max-width: 650px) {
        .ext-create {
            padding: 25px 14px 40px;
        }

        .ext-heading h1 {
            font-size: 25px;
        }

        .ext-card {
            padding: 20px 16px;
        }

        .ext-card-header {
            align-items: flex-start;
        }

        .ext-select-row {
            align-items: stretch;
            flex-direction: column;
        }

        .ext-select-row .ext-btn {
            width: 100%;
        }

        .ext-rental-info {
            padding: 17px 14px;
        }

        .ext-items li {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }

        .ext-item-price {
            text-align: left;
        }

        .ext-total {
            align-items: flex-start;
            flex-direction: column;
        }

        .ext-actions {
            flex-direction: column-reverse;
        }

        .ext-actions .ext-btn {
            width: 100%;
        }
    }
</style>

<div class="ext-create">

    {{-- HEADER --}}
    <div class="ext-heading">
        <h1>Ajukan Perpanjangan Sewa</h1>
        <p>Pilih sewa yang ingin diperpanjang, lalu tentukan tanggal kembali baru.</p>
    </div>

    <div class="ext-card">

        {{-- CARD HEADER --}}
        <div class="ext-card-header">
            <h2>Formulir Perpanjangan</h2>

            <a href="{{ route('rental-extensions.index') }}"
               class="ext-history-link">
                ← Riwayat Perpanjangan
            </a>
        </div>

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="ext-alert ext-alert-error">
                <strong>Periksa kembali pengisian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($rentals->isEmpty())

            <div class="ext-empty">
                <strong>Belum ada sewa yang bisa diperpanjang</strong>
                Anda tidak punya sewa yang sedang berjalan.
            </div>

        @else

            {{-- PILIH SEWA --}}
            <form method="GET" action="{{ route('rental-extensions.create') }}">

                <div class="ext-select-row">
                    <div class="ext-section">
                        <label for="rental_id" class="ext-label">
                            Pilih sewa yang ingin diperpanjang
                        </label>

                        <select id="rental_id"
                                name="rental_id"
                                class="ext-control"
                                required>
                            <option value="">-- Pilih Sewa --</option>

                            @foreach ($rentals as $item)
                                <option value="{{ $item->id }}"
                                    @selected(old('rental_id', $selected?->id) == $item->id)>
                                    Sewa #{{ $item->id }}
                                    (batas kembali {{ $item->tanggal_kembali_rencana->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="ext-btn ext-btn-primary">
                        Pilih Sewa
                    </button>
                </div>

            </form>

            {{-- DETAIL SEWA TERPILIH --}}
            @if ($selected)

                @php
                    $biayaPerHari = $selected->details->sum(
                        fn($d) => $d->jumlah * (float) $d->tarif_harian
                    );

                    $maks = \App\Services\RentalExtensionService::MAKS_HARI_TAMBAHAN;

                    $minTanggal = $selected->tanggal_kembali_rencana
                        ->copy()->addDay()->toDateString();

                    $maksTanggal = $selected->tanggal_kembali_rencana
                        ->copy()->addDays($maks)->toDateString();
                @endphp

                <div class="ext-rental-info">

                    <div class="ext-rental-top">
                        <strong>Sewa #{{ $selected->id }}</strong>
                    </div>

                    <div class="ext-rental-date">
                        Batas kembali sekarang:
                        <strong>
                            {{ $selected->tanggal_kembali_rencana->format('d M Y') }}
                        </strong>
                    </div>

                    <ul class="ext-items">
                        @foreach ($selected->details as $detail)
                            <li>
                                <span class="ext-item-name">
                                    {{ $detail->perlengkapan->nama ?? 'Alat dihapus' }}
                                    × {{ $detail->jumlah }}
                                </span>

                                <span class="ext-item-price">
                                    Rp {{ number_format((float) $detail->tarif_harian, 0, ',', '.') }} / hari
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="ext-total">
                        <span>Biaya tambahan per hari</span>
                        <strong>
                            Rp {{ number_format($biayaPerHari, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

                {{-- FORM PENGAJUAN --}}
                <form method="POST" action="{{ route('rental-extensions.store') }}">
                    @csrf

                    <input type="hidden"
                           name="rental_id"
                           value="{{ $selected->id }}">

                    {{-- TANGGAL BARU --}}
                    <div class="ext-section">
                        <label for="new_end_date" class="ext-label">
                            Tanggal kembali baru *
                        </label>

                        <input id="new_end_date"
                               type="date"
                               name="new_end_date"
                               class="ext-control"
                               required
                               min="{{ $minTanggal }}"
                               max="{{ $maksTanggal }}"
                               value="{{ old('new_end_date') }}">

                        <p class="ext-hint">
                            Pilih tanggal antara
                            {{ \Carbon\Carbon::parse($minTanggal)->format('d M Y') }}
                            sampai
                            {{ \Carbon\Carbon::parse($maksTanggal)->format('d M Y') }}.
                            Maksimal {{ $maks }} hari tambahan.
                        </p>
                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="ext-section">
                        <label for="payment_method_id" class="ext-label">
                            Metode pembayaran *
                        </label>

                        <select id="payment_method_id"
                                name="payment_method_id"
                                class="ext-control"
                                required>
                            <option value="">-- Pilih Metode Pembayaran --</option>

                            @foreach ($paymentMethods as $metode)
                                <option value="{{ $metode->id }}"
                                    @selected(old('payment_method_id') == $metode->id)>
                                    {{ $metode->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ext-form-divider"></div>

                    {{-- ACTION BUTTON --}}
                    <div class="ext-actions">
                        <a href="{{ route('rental-extensions.index') }}"
                           class="ext-btn ext-btn-outline">
                            Batal
                        </a>

                        <button type="submit"
                                class="ext-btn ext-btn-primary">
                            Ajukan Perpanjangan
                        </button>
                    </div>

                </form>

            @endif

        @endif

    </div>

</div>

@endsection
