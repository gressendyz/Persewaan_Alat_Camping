@extends('app')

@section('title', 'Sewa Perlengkapan Outdoor')

@section('content')

{{-- HERO --}}
<section class="store-hero store-hero-photo">

    <div class="store-hero-content">
        <span class="store-eyebrow">YOUR ADVENTURE STARTS HERE</span>

        <h1>
            Siapkan Petualanganmu,
            <span>Kami Siapkan Peralatannya.</span>
        </h1>

        <p>
            Tidak perlu membeli semua perlengkapan camping.
            Temukan dan sewa berbagai peralatan outdoor
            bersama CampRent.
        </p>

        <div class="store-hero-actions">
            @guest
                <a href="{{ route('register') }}" class="store-primary-button">
                    Mulai Menyewa <span>→</span>
                </a>
                <a href="{{ route('login') }}" class="store-secondary-button">
                    Masuk Akun
                </a>
            @endguest

            @auth
                @if (auth()->user()->role?->name === 'penyewa')
                    <a href="{{ route('categories.browse') }}" class="store-primary-button">
                        Jelajahi Perlengkapan <span>→</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="store-primary-button">
                        Buka Dashboard <span>→</span>
                    </a>
                @endif
            @endauth
        </div>

        <div class="store-hero-note">
            <span>✓</span> Praktis
            <span>✓</span> Harga Terjangkau
            <span>✓</span> Siap Berpetualang
        </div>
    </div>

    <div class="store-hero-photo-wrap">
        <img
            src="{{ asset('images/camping-hero.webp') }}"
            alt="Suasana camping di tepi danau dan pegunungan"
            class="store-hero-image"
        >

        <div class="store-photo-caption">
            <span>EXPLORE THE OUTDOORS</span>
            <strong>Gear up. Get out.</strong>
        </div>
    </div>

</section>

{{-- BENEFITS --}}
<section class="store-benefits">

    <div>
        <span>🎒</span>
        <div>
            <strong>Beragam Perlengkapan</strong>
            <small>Pilihan alat untuk kebutuhan camping</small>
        </div>
    </div>

    <div>
        <span>💰</span>
        <div>
            <strong>Lebih Hemat</strong>
            <small>Sewa sesuai kebutuhan dan durasi</small>
        </div>
    </div>

    <div>
        <span>📋</span>
        <div>
            <strong>Pemesanan Mudah</strong>
            <small>Ajukan penyewaan secara online</small>
        </div>
    </div>

</section>

{{-- PRODUK PILIHAN --}}
<section class="store-section">

    <div class="store-section-heading">
        <div>
            <span class="store-eyebrow">OUR EQUIPMENT</span>

            <h2>Perlengkapan untuk Setiap Petualangan</h2>

            <p>
                Persiapkan perjalananmu dengan perlengkapan
                outdoor yang tepat.
            </p>
        </div>

        @auth
            @if (auth()->user()->role?->name === 'penyewa')
                <a href="{{ route('categories.browse') }}" class="store-text-link">
                    Jelajahi Semua →
                </a>
            @endif
        @endauth
    </div>

    <div class="store-product-grid">

        {{-- TENDA CAMPING --}}
        <a href="{{ route('categories.products', 11) }}"
           class="store-product-card">

            <div class="store-product-image">
                <img
                    src="{{ asset('images/tenda-camping.webp') }}"
                    alt="Tenda camping hijau"
                    loading="lazy"
                >

                <span class="store-product-tag">SHELTER</span>
            </div>

            <div class="store-product-info">
                <span class="store-product-category">
                    PERLENGKAPAN CAMPING
                </span>

                <h3>Tenda Camping</h3>

                <p>
                    Tempat berlindung yang nyaman selama perjalanan.
                </p>
            </div>

        </a>

        {{-- CARRIER GUNUNG --}}
        <a href="{{ route('categories.products', 12) }}"
           class="store-product-card">

            <div class="store-product-image">
                <img
                    src="{{ asset('images/carrier.webp') }}"
                    alt="Carrier hiking warna hijau"
                    loading="lazy"
                >

                <span class="store-product-tag">HIKING</span>
            </div>

            <div class="store-product-info">
                <span class="store-product-category">
                    TAS OUTDOOR
                </span>

                <h3>Carrier Gunung</h3>

                <p>
                    Bawa kebutuhan perjalanan dengan lebih praktis.
                </p>
            </div>

        </a>

        {{-- SEPATU HIKING --}}
        <a href="{{ route('categories.products', 5) }}"
           class="store-product-card">

            <div class="store-product-image">
                <img
                    src="{{ asset('images/sepatu-hiking.webp') }}"
                    alt="Sepatu hiking"
                    loading="lazy"
                >

                <span class="store-product-tag">FOOTWEAR</span>
            </div>

            <div class="store-product-info">
                <span class="store-product-category">
                    PERLENGKAPAN HIKING
                </span>

                <h3>Sepatu Hiking</h3>

                <p>
                    Dukung langkahmu menjelajahi alam terbuka.
                </p>
            </div>

        </a>

        {{-- SLEEPING BAG --}}
        <a href="{{ route('categories.products', 13) }}"
           class="store-product-card">

            <div class="store-product-image">
                <img
                    src="{{ asset('images/sleeping-bag.webp') }}"
                    alt="Sleeping bag warna hitam"
                    loading="lazy"
                >

                <span class="store-product-tag">COMFORT</span>
            </div>

            <div class="store-product-info">
                <span class="store-product-category">
                    PERLENGKAPAN TIDUR
                </span>

                <h3>Sleeping Bag</h3>

                <p>
                    Teman istirahat setelah aktivitas di alam.
                </p>
            </div>

        </a>

    </div>

</section>

{{-- HOW IT WORKS --}}
<section class="store-how-section">

    <div class="store-how-heading">
        <span class="store-eyebrow">HOW IT WORKS</span>

        <h2>Mulai Petualangan dalam 3 Langkah</h2>

        <p>
            Proses penyewaan sederhana agar kamu
            bisa lebih fokus menikmati perjalanan.
        </p>
    </div>

    <div class="store-how-grid">

        <div class="store-how-card">
            <span class="store-step">01</span>
            <div class="store-how-icon">🔎</div>
            <h3>Pilih Perlengkapan</h3>
            <p>
                Jelajahi katalog dan pilih alat camping sesuai kebutuhanmu.
            </p>
        </div>

        <div class="store-how-card">
            <span class="store-step">02</span>
            <div class="store-how-icon">📝</div>
            <h3>Ajukan Penyewaan</h3>
            <p>
                Tentukan jadwal penyewaan dan kirim pengajuan melalui CampRent.
            </p>
        </div>

        <div class="store-how-card">
            <span class="store-step">03</span>
            <div class="store-how-icon">🏕️</div>
            <h3>Bayar & Ambil Alat</h3>
            <p>
                Selesaikan pembayaran dan ambil perlengkapan untuk petualanganmu.
            </p>
        </div>

    </div>

</section>

{{-- CTA --}}
<section class="store-cta">

    <div>
        <span class="store-eyebrow">READY FOR YOUR NEXT TRIP?</span>

        <h2>
            Petualangan Besar Dimulai dari Persiapan yang Tepat.
        </h2>

        <p>
            Temukan perlengkapan camping yang kamu butuhkan
            dan mulai rencanakan perjalananmu bersama CampRent.
        </p>
    </div>

    @guest
        <a href="{{ route('register') }}" class="store-cta-button">
            Daftar Sekarang →
        </a>
    @endguest

    @auth
        @if (auth()->user()->role?->name === 'penyewa')
            <a href="{{ route('categories.browse') }}" class="store-cta-button">
                Mulai Menyewa →
            </a>
        @else
            <a href="{{ route('dashboard') }}" class="store-cta-button">
                Dashboard Admin →
            </a>
        @endif
    @endauth

</section>

@endsection
