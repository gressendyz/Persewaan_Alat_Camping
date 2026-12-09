@extends('app')

@section('title', 'Kategori Perlengkapan')

@section('content')

<style>
    .catalog-container {
        max-width: 1180px;
        margin: auto;
        padding: 40px 20px 70px;
    }

    .catalog-heading {
        margin-bottom: 30px;
    }

    .catalog-heading h1 {
        color: #174d38;
        font-size: 32px;
        margin: 0 0 10px;
    }

    .catalog-heading p {
        color: #777f77;
        font-size: 14px;
    }

    .category-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .category-card {
        display: block;
        background: white;
        border: 1px solid #e9ebe5;
        border-radius: 12px;
        overflow: hidden;
        color: inherit;
        text-decoration: none;
        transition: .2s ease;
    }

    .category-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(23,77,56,.08);
    }

    .category-card-image {
        height: 210px;
        background: #f1f0e9;
        overflow: hidden;
    }

    .category-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .category-card-content {
        padding: 20px;
    }

    .category-card-content h3 {
        color: #174d38;
        font-size: 18px;
        margin: 0 0 8px;
    }

    .category-card-content p {
        color: #777f77;
        font-size: 13px;
        line-height: 1.6;
        margin: 0 0 15px;
    }

    .category-card-link {
        color: #286b4d;
        font-size: 12px;
        font-weight: 700;
    }

    .catalog-empty {
        padding: 45px 20px;
        text-align: center;
        background: white;
        border-radius: 12px;
        color: #777f77;
    }

    @media(max-width: 750px) {
        .category-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 480px) {
        .category-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="catalog-container">

    <div class="catalog-heading">
        <span class="store-eyebrow">EXPLORE OUR COLLECTION</span>
        <h1>Kategori Perlengkapan</h1>
        <p>
            Temukan perlengkapan yang kamu butuhkan
            untuk petualangan berikutnya.
        </p>
    </div>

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
                    } elseif (
                        str_contains($name, 'carrier') ||
                        str_contains($name, 'tas')
                    ) {
                        $image = 'images/carrier.webp';
                    } elseif (
                        str_contains($name, 'sepatu') ||
                        str_contains($name, 'hiking')
                    ) {
                        $image = 'images/sepatu-hiking.webp';
                    } elseif (
                        str_contains($name, 'tidur') ||
                        str_contains($name, 'sleeping')
                    ) {
                        $image = 'images/sleeping-bag.webp';
                    } else {
                        $image = 'images/camping-hero.webp';
                    }
                @endphp

                <a href="{{ route('categories.products', $category) }}"
                   class="category-card">

                    <div class="category-card-image">
                        <img src="{{ asset($image) }}"
                             alt="{{ $category->name }}"
                             loading="lazy">
                    </div>

                    <div class="category-card-content">
                        <h3>{{ $category->name }}</h3>

                        <p>
                            {{ $category->description ?? 'Temukan perlengkapan dalam kategori ini.' }}
                        </p>

                        <span class="category-card-link">
                            {{ $category->perlengkapans_count }} perlengkapan →
                        </span>
                    </div>

                </a>

            @endforeach

        </div>

    @endif

</div>

@endsection
