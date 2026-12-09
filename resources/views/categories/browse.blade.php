@extends('app')

@section('title', 'Kategori Perlengkapan')

@section('content')

<style>
    /* =====================================
       CATEGORY PAGE
    ===================================== */

    .catalog-container {
        max-width: 1180px;
        margin: auto;
        padding: 45px 20px 70px;
    }

    /* HEADER */

    .catalog-heading {
        margin-bottom: 28px;
    }

    .catalog-eyebrow {
        color: #a96e3d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    .catalog-heading h1 {
        color: #174d38;
        font-size: 30px;
        font-weight: 800;
        margin: 9px 0;
    }

    .catalog-heading p {
        color: #777f77;
        font-size: 13px;
        margin: 0;
        line-height: 1.7;
    }

    /* GRID */

    .category-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    /* CARD */

    .category-card {
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #eaece6;
        border-radius: 10px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        transition: .25s ease;
        min-width: 0;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(23, 77, 56, .09);
    }

    /* IMAGE */

    .category-card-image {
        position: relative;
        height: 165px;
        padding: 12px;
        background: #f7f7f3;
        overflow: hidden;
    }

    .category-card-image img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: contain;
        object-position: center;
        transition: transform .3s ease;
    }

    .category-card:hover .category-card-image img {
        transform: scale(1.04);
    }

    /* CATEGORY LABEL */

    .category-label {
        position: absolute;
        top: 10px;
        left: 10px;
        padding: 5px 8px;
        border-radius: 3px;
        background: #174d38;
        color: white;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    /* CARD CONTENT */

    .category-card-content {
        padding: 14px 15px 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .category-card-content h3 {
        color: #174d38;
        font-size: 15px;
        font-weight: 750;
        margin: 0 0 7px;
        line-height: 1.4;
    }

    .category-card-content p {
        color: #777f77;
        font-size: 11px;
        line-height: 1.6;
        margin: 0 0 13px;
        min-height: 36px;
    }

    .category-card-link {
        color: #286b4d;
        font-size: 10px;
        font-weight: 800;
        margin-top: auto;
        letter-spacing: .3px;
    }

    .category-card:hover .category-card-link {
        color: #a96e3d;
    }

    /* EMPTY STATE */

    .catalog-empty {
        background: white;
        padding: 45px 20px;
        text-align: center;
        border: 1px solid #eaece6;
        border-radius: 10px;
        color: #777f77;
    }

    .catalog-empty h3 {
        color: #174d38;
    }

    /* TABLET */

    @media (max-width: 900px) {
        .category-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* SMALL TABLET */

    @media (max-width: 650px) {
        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .category-card-image {
            height: 145px;
        }
    }

    /* MOBILE */

    @media (max-width: 420px) {
        .catalog-container {
            padding: 30px 13px 45px;
        }

        .catalog-heading h1 {
            font-size: 24px;
        }

        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .category-card-image {
            height: 125px;
            padding: 8px;
        }

        .category-card-content {
            padding: 11px;
        }

        .category-card-content h3 {
            font-size: 13px;
        }
    }
</style>


<div class="catalog-container">

    {{-- HEADER --}}

    <div class="catalog-heading">

        <span class="catalog-eyebrow">
            EXPLORE OUR COLLECTION
        </span>

        <h1>Kategori Perlengkapan</h1>

        <p>
            Temukan perlengkapan yang kamu butuhkan
            untuk petualangan berikutnya.
        </p>

    </div>


    {{-- CATEGORY LIST --}}

    @if ($categories->isEmpty())

        <div class="catalog-empty">
            <h3>Belum ada kategori tersedia</h3>
            <p>Silakan kembali lagi nanti.</p>
        </div>

    @else

        <div class="category-grid">

            @foreach ($categories as $category)

                @php
                    $name = strtolower($category->name);

                    if (str_contains($name, 'tenda')) {
                        $image = 'images/tenda-camping.webp';
                        $label = 'Camping';

                    } elseif (
                        str_contains($name, 'carrier') ||
                        str_contains($name, 'tas')
                    ) {
                        $image = 'images/carrier.webp';
                        $label = 'Outdoor';

                    } elseif (
                        str_contains($name, 'sepatu') ||
                        str_contains($name, 'hiking')
                    ) {
                        $image = 'images/sepatu-hiking.webp';
                        $label = 'Footwear';

                    } elseif (
                        str_contains($name, 'tidur') ||
                        str_contains($name, 'sleeping')
                    ) {
                        $image = 'images/sleeping-bag.webp';
                        $label = 'Comfort';

                    } elseif (str_contains($name, 'masak')) {
                        $image = 'images/alat-masak.webp';
                        $label = 'Cooking';

                    } elseif (str_contains($name, 'penerangan')) {
                        $image = 'images/penerangan.webp';
                        $label = 'Lighting';

                    } else {
                        $image = 'images/camping-hero.webp';
                        $label = 'Equipment';
                    }
                @endphp


                <a href="{{ route('categories.products', $category) }}"
                   class="category-card">

                    <div class="category-card-image">

                        <span class="category-label">
                            {{ $label }}
                        </span>

                        <img
                            src="{{ asset($image) }}"
                            alt="{{ $category->name }}"
                            loading="lazy"
                        >

                    </div>


                    <div class="category-card-content">

                        <h3>{{ $category->name }}</h3>

                        <p>
                            {{ $category->description ?? 'Temukan perlengkapan dalam kategori ini.' }}
                        </p>

                        <span class="category-card-link">
                            LIHAT PERLENGKAPAN →
                        </span>

                    </div>

                </a>

            @endforeach

        </div>

    @endif

</div>

@endsection
