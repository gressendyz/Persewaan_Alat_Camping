@extends('app')

@section('title', 'Pengajuan Sewa')

@section('content')

<style>
    .rental-create-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 45px 28px 70px;
        color: #263c31;
    }

    /* HEADER */
    .rental-create-header {
        margin-bottom: 28px;
    }

    .rental-create-header .store-eyebrow {
        color: #8b9a8d;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
    }

    .rental-create-header h1 {
        margin: 8px 0;
        color: #174d38;
        font-size: 34px;
        font-weight: 800;
    }

    .rental-create-header p {
        margin: 0;
        color: #7b867d;
        font-size: 14px;
        line-height: 1.7;
    }

    /* CARD UTAMA */
    .rental-create-card {
        margin-bottom: 25px;
        padding: 28px;
        background: #fff;
        border: 1px solid #e8eee8;
        border-radius: 16px;
        box-shadow: 0 5px 22px rgba(30, 65, 43, .05);
    }

    .rental-card-heading {
        margin-bottom: 22px;
    }

    .rental-card-heading h2 {
        margin: 0 0 7px;
        color: #174d38;
        font-size: 19px;
        font-weight: 750;
    }

    .rental-card-heading p {
        margin: 0;
        color: #89928b;
        font-size: 13px;
        line-height: 1.6;
    }

    /* FORM TANGGAL */
    .rental-date-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 23px;
    }

    .rental-form-group label {
        display: block;
        margin-bottom: 9px;
        color: #344b3c;
        font-size: 13px;
        font-weight: 700;
    }

    .rental-form-group input {
        width: 100%;
        min-height: 46px;
        box-sizing: border-box;
        padding: 11px 13px;
        border: 1px solid #dce6dc;
        border-radius: 9px;
        background: #fbfcfa;
        color: #344b3c;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: .2s ease;
    }

    .rental-form-group input:focus {
        border-color: #286b4d;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(40, 107, 77, .10);
    }

    /* TOMBOL */
    .rental-primary-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 45px;
        padding: 0 23px;
        border: none;
        border-radius: 9px;
        background: #174d38;
        color: #fff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .rental-primary-button:hover {
        background: #286b4d;
        transform: translateY(-1px);
    }

    .rental-primary-button:disabled {
        background: #aab8ad;
        cursor: not-allowed;
        transform: none;
    }

    /* NOTIFIKASI */
    .rental-alert {
        margin-bottom: 22px;
        padding: 15px 18px;
        border-radius: 10px;
        font-size: 13px;
        line-height: 1.7;
    }

    .rental-alert-success {
        border: 1px solid #cce7d3;
        background: #edf8ef;
        color: #286b45;
    }

    .rental-alert-error {
        border: 1px solid #f1d0cc;
        background: #fff1ef;
        color: #a33d34;
    }

    .rental-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    /* INFORMASI TANGGAL */
    .rental-result-info {
        margin-bottom: 22px;
        padding: 14px 17px;
        border-left: 4px solid #4d8963;
        border-radius: 6px;
        background: #f2f7f1;
        color: #526b58;
        font-size: 13px;
        line-height: 1.7;
    }

    /* GRID KERANJANG */
    .rental-cart-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .rental-cart-item {
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: 18px;
        border: 1px solid #e7eee7;
        border-radius: 13px;
        background: #fff;
        transition: .2s ease;
    }

    .rental-cart-item:hover {
        border-color: #a9c8b1;
        box-shadow: 0 5px 18px rgba(30, 65, 43, .07);
        transform: translateY(-2px);
    }

    /* FOTO PRODUK */
    .rental-cart-image {
        width: 100%;
        height: 155px;
        margin-bottom: 16px;
        overflow: hidden;
        border-radius: 10px;
        background: #f4f6f1;
    }

    .rental-cart-image img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform .3s ease;
    }

    .rental-cart-item:hover .rental-cart-image img {
        transform: scale(1.05);
    }

    /* STOK */
    .rental-cart-top {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        min-height: 30px;
        margin-bottom: 10px;
    }

    .rental-cart-stock {
        padding: 7px 10px;
        border-radius: 20px;
        background: #e8f5eb;
        color: #287044;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .rental-cart-stock.unavailable {
        background: #fcecea;
        color: #ad443a;
    }

    /* NAMA DAN HARGA */
    .rental-cart-item h3 {
        margin: 0 0 8px;
        color: #244b35;
        font-size: 16px;
        font-weight: 750;
    }

    .rental-cart-price {
        margin-bottom: 17px;
        color: #286b4d;
        font-size: 15px;
        font-weight: 750;
    }

    .rental-cart-price small {
        color: #89928b;
        font-size: 11px;
        font-weight: 400;
    }

    /* INPUT JUMLAH */
    .rental-cart-quantity {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #edf0eb;
    }

    .rental-cart-quantity label {
        color: #66746a;
        font-size: 12px;
        font-weight: 600;
    }

    .rental-cart-quantity input {
        width: 78px;
        box-sizing: border-box;
        padding: 9px;
        border: 1px solid #dce6dc;
        border-radius: 8px;
        background: #fbfcfa;
        color: #344b3c;
        font-family: inherit;
        font-size: 13px;
        text-align: center;
        outline: none;
    }

    .rental-cart-quantity input:focus {
        border-color: #286b4d;
        box-shadow: 0 0 0 3px rgba(40, 107, 77, .09);
    }

    .rental-cart-unavailable {
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #edf0eb;
        color: #ad443a;
        font-size: 12px;
        font-weight: 600;
    }

    /* BAGIAN AJUKAN */
    .rental-submit-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #edf0eb;
    }

    .rental-submit-note {
        color: #879187;
        font-size: 12px;
        line-height: 1.6;
    }

    /* KOSONG */
    .rental-empty-message {
        padding: 28px 18px;
        border-radius: 10px;
        background: #f7f9f6;
        color: #78867a;
        font-size: 13px;
        text-align: center;
    }

    /* KEMBALI */
    .rental-back-link {
        display: inline-block;
        margin-top: 3px;
        color: #286b4d;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }

    .rental-back-link:hover {
        color: #174d38;
        text-decoration: underline;
    }

    /* RESPONSIVE */
    @media (max-width: 650px) {
        .rental-create-page {
            padding: 30px 15px 50px;
        }

        .rental-create-header h1 {
            font-size: 27px;
        }

        .rental-create-card {
            padding: 20px 16px;
        }

        .rental-date-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .rental-cart-grid {
            grid-template-columns: 1fr;
        }

        .rental-cart-image {
            height: 180px;
        }

        .rental-primary-button {
            width: 100%;
            box-sizing: border-box;
        }

        .rental-submit-area {
            align-items: stretch;
            flex-direction: column;
        }
    }
</style>


<div class="rental-create-page">

    {{-- HEADER --}}
    <header class="rental-create-header">

        <span class="store-eyebrow">
            CAMPRENT RENTAL SERVICE
        </span>

        <h1>Pengajuan Sewa</h1>

        <p>
            Pilih tanggal penyewaan dan perlengkapan yang kamu butuhkan
            untuk memulai petualanganmu.
        </p>

    </header>


    {{-- NOTIFIKASI SUKSES --}}
    @if (session('status'))
        <div class="rental-alert rental-alert-success" role="status">
            {{ session('status') }}
        </div>
    @endif


    {{-- NOTIFIKASI ERROR --}}
    @if ($errors->any())
        <div class="rental-alert rental-alert-error" role="alert">

            <strong>Pengajuan belum dapat diproses.</strong>

            <p>Periksa kembali informasi berikut:</p>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    {{-- 01. PILIH TANGGAL --}}
    <section class="rental-create-card">

        <div class="rental-card-heading">

            <h2>01. Tentukan Jadwal Penyewaan</h2>

            <p>
                Pilih tanggal mulai dan tanggal kembali untuk
                melihat ketersediaan perlengkapan.
            </p>

        </div>

        <form method="GET" action="{{ route('rentals.create') }}">

            <div class="rental-date-grid">

                <div class="rental-form-group">

                    <label for="tanggal_mulai">
                        Tanggal Mulai
                    </label>

                    <input
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        type="date"
                        value="{{ old('tanggal_mulai', $tanggal['tanggal_mulai'] ?? '') }}"
                        required
                    >

                </div>

                <div class="rental-form-group">

                    <label for="tanggal_kembali_rencana">
                        Tanggal Kembali
                    </label>

                    <input
                        id="tanggal_kembali_rencana"
                        name="tanggal_kembali_rencana"
                        type="date"
                        value="{{ old('tanggal_kembali_rencana', $tanggal['tanggal_kembali_rencana'] ?? '') }}"
                        required
                    >

                </div>

            </div>

            <button type="submit" class="rental-primary-button">
                Cek Ketersediaan →
            </button>

        </form>

    </section>


    {{-- 02. PILIH PERLENGKAPAN --}}
    @if ($perlengkapans->isEmpty())

        <section class="rental-create-card">

            <div class="rental-empty-message">
                Belum ada perlengkapan aktif yang tersedia.
            </div>

        </section>

    @elseif (isset($tanggal['tanggal_mulai'], $tanggal['tanggal_kembali_rencana']))

        <section class="rental-create-card">

            <div class="rental-card-heading">

                <h2>02. Pilih Perlengkapan</h2>

                <p>
                    Pilih perlengkapan dan masukkan jumlah unit
                    yang ingin kamu sewa.
                </p>

            </div>


            {{-- INFORMASI TANGGAL --}}
            <div class="rental-result-info">

                <strong>Jadwal penyewaan:</strong><br>

                {{ $tanggal['tanggal_mulai'] }}
                sampai
                {{ $tanggal['tanggal_kembali_rencana'] }}

            </div>


            {{-- FORM KERANJANG --}}
            <form method="POST" action="{{ route('rentals.store') }}">

                @csrf

                <input
                    type="hidden"
                    name="tanggal_mulai"
                    value="{{ $tanggal['tanggal_mulai'] }}"
                >

                <input
                    type="hidden"
                    name="tanggal_kembali_rencana"
                    value="{{ $tanggal['tanggal_kembali_rencana'] }}"
                >


                {{-- GRID CARD PERLENGKAPAN --}}
                <div class="rental-cart-grid">

                    @foreach ($perlengkapans as $alat)

                        @php
                            $sisa = $sisaPerAlat[$alat->id];
                            $namaAlat = strtolower($alat->nama);

                            /*
                             * GAMBAR PRODUK
                             * Gambar dipilih berdasarkan nama barang,
                             * bukan berdasarkan kategori.
                             */

                            if (str_contains($namaAlat, 'headlamp')) {
                                $gambarAlat = 'images/headlamp.webp';
                                $fallbackGambar = 'images/penerangan.webp';

                            } elseif (
                                str_contains($namaAlat, 'lampu tenda') ||
                                str_contains($namaAlat, 'lampu led')
                            ) {
                                $gambarAlat = 'images/lampu-tenda.webp';
                                $fallbackGambar = 'images/penerangan.webp';

                            } elseif (str_contains($namaAlat, 'kompor')) {
                                $gambarAlat = 'images/kompor-portable.webp';
                                $fallbackGambar = 'images/alat-masak.webp';

                            } elseif (str_contains($namaAlat, 'nesting')) {
                                $gambarAlat = 'images/nesting.webp';
                                $fallbackGambar = 'images/alat-masak.webp';

                            } elseif (str_contains($namaAlat, 'matras')) {
                                $gambarAlat = 'images/matras.webp';
                                $fallbackGambar = 'images/sleeping-bag.webp';

                            } elseif (str_contains($namaAlat, 'sleeping bag')) {
                                $gambarAlat = 'images/sleeping-bag.webp';
                                $fallbackGambar = 'images/sleeping-bag.webp';

                            } elseif (str_contains($namaAlat, 'daypack')) {
                                $gambarAlat = 'images/daypack.webp';
                                $fallbackGambar = 'images/carrier.webp';

                            } elseif (str_contains($namaAlat, 'carrier')) {
                                $gambarAlat = 'images/carrier.webp';
                                $fallbackGambar = 'images/carrier.webp';

                            } elseif (str_contains($namaAlat, 'sepatu')) {
                                $gambarAlat = 'images/sepatu-hiking.webp';
                                $fallbackGambar = 'images/sepatu-hiking.webp';

                            } elseif (str_contains($namaAlat, 'tenda')) {
                                $gambarAlat = 'images/tenda-camping.webp';
                                $fallbackGambar = 'images/tenda-camping.webp';

                            } else {
                                $gambarAlat = 'images/camping-hero.webp';
                                $fallbackGambar = 'images/camping-hero.webp';
                            }
                        @endphp

                        <div class="rental-cart-item">

                            {{-- FOTO PRODUK --}}
                            <div class="rental-cart-image">

                                <img
                                    src="{{ asset($gambarAlat) }}"
                                    alt="{{ $alat->nama }}"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset($fallbackGambar) }}';"
                                >

                            </div>


                            {{-- STOK --}}
                            <div class="rental-cart-top">

                                @if ($sisa > 0)

                                    <span class="rental-cart-stock">
                                        {{ $sisa }} unit tersedia
                                    </span>

                                @else

                                    <span class="rental-cart-stock unavailable">
                                        Stok penuh
                                    </span>

                                @endif

                            </div>


                            {{-- NAMA PERLENGKAPAN --}}
                            <h3>{{ $alat->nama }}</h3>


                            {{-- HARGA --}}
                            <div class="rental-cart-price">

                                Rp{{ number_format($alat->tarif_harian, 0, ',', '.') }}

                                <small>/ hari</small>

                            </div>


                            {{-- INPUT JUMLAH --}}
                            @if ($sisa > 0)

                                <div class="rental-cart-quantity">

                                    <label for="jumlah-{{ $alat->id }}">
                                        Jumlah sewa
                                    </label>

                                    <input
                                        id="jumlah-{{ $alat->id }}"
                                        type="number"
                                        name="jumlah[{{ $alat->id }}]"
                                        min="0"
                                        max="{{ $sisa }}"
                                        step="1"
                                        value="{{ min($sisa, (int) old('jumlah.' . $alat->id, 0)) }}"
                                        aria-label="Jumlah sewa {{ $alat->nama }}"
                                    >

                                </div>

                            @else

                                <div class="rental-cart-unavailable">
                                    Belum tersedia untuk tanggal ini.
                                </div>

                            @endif

                        </div>

                    @endforeach

                </div>


                {{-- TOMBOL AJUKAN --}}
                <div class="rental-submit-area">

                    <span class="rental-submit-note">
                        Pastikan jumlah unit sesuai dengan kebutuhanmu.
                    </span>

                    <button
                        type="submit"
                        class="rental-primary-button"
                        @disabled(max($sisaPerAlat) === 0)
                    >
                        Ajukan Sewa →
                    </button>

                </div>

            </form>

        </section>

    @endif


    {{-- KEMBALI --}}
    <a href="{{ route('dashboard') }}" class="rental-back-link">
        ← Kembali ke Dashboard
    </a>

</div>

@endsection
