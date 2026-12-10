@extends('app')

@section('title', $category->name)

@section('content')

<style>
    .products-container {
        max-width: 1180px;
        margin: auto;
        padding: 40px 20px 70px;
    }

    .products-header {
        margin-bottom: 30px;
    }

    .products-header a {
        color: #286b4d;
        font-size: 13px;
        text-decoration: none;
        font-weight: 600;
    }

    .products-header h1 {
        color: #174d38;
        font-size: 32px;
        margin: 18px 0 8px;
        font-weight: 800;
    }

    .products-header p {
        color: #777f77;
        font-size: 14px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .product-card {
        border: 1px solid #e9ebe5;
        border-radius: 12px;
        background: white;
        overflow: hidden;
        transition: .25s ease;
    }

    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(23, 77, 56, .09);
    }

    .product-photo {
        height: 245px;
        padding: 14px;
        background: #f7f7f3;
        overflow: hidden;
    }

    .product-photo img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: contain;
        object-position: center;
        transition: transform .3s ease;
    }

    .product-card:hover .product-photo img {
        transform: scale(1.04);
    }

    .product-content {
        padding: 18px;
    }

    .product-content h3 {
        color: #174d38;
        font-size: 16px;
        margin: 0 0 8px;
        font-weight: 750;
    }

    .product-description {
        min-height: 38px;
        color: #777f77;
        font-size: 12px;
        line-height: 1.6;
    }

    .product-price {
        margin: 15px 0 5px;
        color: #174d38;
        font-size: 19px;
        font-weight: 800;
    }

    .product-price small {
        font-size: 11px;
        font-weight: 400;
    }

    .product-stock {
        color: #777f77;
        font-size: 11px;
        margin-bottom: 15px;
    }

    .product-action {
        display: block;
        padding: 12px;
        border-radius: 7px;
        background: #174d38;
        color: white;
        text-align: center;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .product-action:hover {
        background: #286b4d;
        color: white;
    }

    .product-empty {
        padding: 45px 20px;
        border-radius: 12px;
        background: white;
        text-align: center;
        color: #777f77;
    }

    @media(max-width: 900px) {
        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 520px) {
        .products-container {
            padding: 30px 13px 45px;
        }

        .products-header h1 {
            font-size: 25px;
        }

        .products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-photo {
            height: 155px;
            padding: 8px;
        }

        .product-content {
            padding: 12px;
        }

        .product-content h3 {
            font-size: 13px;
        }

        .product-price {
            font-size: 16px;
        }
    }
</style>

<div class="products-container">

    <div class="products-header">
        <a href="{{ route('categories.browse') }}">
            ← Kembali ke Kategori
        </a>

        <h1>{{ $category->name }}</h1>

        <p>
            {{ $category->description ?? 'Temukan perlengkapan yang tersedia dalam kategori ini.' }}
        </p>
    </div>

    @if ($perlengkapans->isEmpty())

        <div class="product-empty">
            <h3>Belum ada perlengkapan tersedia</h3>
            <p>
                Perlengkapan dalam kategori ini belum tersedia untuk disewa.
            </p>
        </div>

    @else

        <div class="products-grid">

            @foreach ($perlengkapans as $item)

                @php
                    $name = strtolower($item->nama);

                    if (str_contains($name, 'headlamp')) {
                        $image = 'images/headlamp.webp';
                    } elseif (
                        str_contains($name, 'lampu tenda') ||
                        str_contains($name, 'lampu led')
                    ) {
                        $image = 'images/lampu-tenda.webp';
                    } elseif (str_contains($name, 'kompor')) {
                        $image = 'images/kompor-portable.webp';
                    } elseif (str_contains($name, 'nesting')) {
                        $image = 'images/nesting.webp';
                    } elseif (str_contains($name, 'matras')) {
                        $image = 'images/matras.webp';
                    } elseif (str_contains($name, 'sleeping bag')) {
                        $image = 'images/sleeping-bag.webp';
                    } elseif (str_contains($name, 'daypack')) {
                        $image = 'images/daypack.webp';
                    } elseif (str_contains($name, 'carrier')) {
                        $image = 'images/carrier.webp';
                    } elseif (str_contains($name, 'sepatu')) {
                        $image = 'images/sepatu-hiking.webp';
                    } elseif (str_contains($name, 'tenda')) {
                        $image = 'images/tenda-camping.webp';
                    } else {
                        $image = 'images/camping-hero.webp';
                    }
                @endphp

                <article class="product-card">

                    <div class="product-photo">
                        <img
                            src="{{ asset($image) }}"
                            alt="{{ $item->nama }}"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='{{ asset('images/camping-hero.webp') }}';"
                        >
                    </div>

                    <div class="product-content">

                        <h3>{{ $item->nama }}</h3>

                        <div class="product-description">
                            {{ $item->deskripsi ?? 'Perlengkapan camping untuk menemani petualanganmu.' }}
                        </div>

                        <div class="product-price">
                            Rp{{ number_format((float) $item->tarif_harian, 0, ',', '.') }}
                            <small>/ hari</small>
                        </div>

                        <div class="product-stock">
                            Stok tersedia: {{ $item->stok_tersedia }}
                        </div>

                        @auth
                            @if (auth()->user()->role?->name === 'penyewa')
                            <a href="{{ route('rentals.create', ['kategori_ids' => [$category->id]]) }}"
                            class="product-action">
                                Ajukan Sewa →
                            </a>
                            @else
                                <span class="product-stock">
                                    Login sebagai penyewa untuk menyewa.
                                </span>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="product-action">
                                Login untuk Menyewa →
                            </a>
                        @endauth

                    </div>

                </article>

            @endforeach

        </div>

    @endif

</div>

@endsection
