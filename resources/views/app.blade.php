<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Beranda') | CampRent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="store-navbar">
        <div class="store-nav-inner">

            {{-- LOGO --}}
            <a href="{{ auth()->check() && auth()->user()->role?->name === 'admin' ? route('dashboard') : url('/') }}"
               class="store-brand">
                <span class="store-brand-icon">🏕️</span>
                <span>Camp<span>Rent.</span></span>
            </a>

            <nav class="store-nav-links">

                {{-- NAVBAR GUEST --}}
                @guest
                    <a href="{{ url('/') }}">Beranda</a>

                    <a href="{{ route('login') }}">Masuk</a>

                    <a href="{{ route('register') }}" class="store-nav-button">
                        Daftar Sekarang
                    </a>
                @endguest

                {{-- NAVBAR USER LOGIN --}}
                @auth

                    {{-- ADMIN --}}
                    @if (auth()->user()->role?->name === 'admin')

                        <a href="{{ route('dashboard') }}">Dashboard</a>

                        <form method="POST"
                            action="{{ route('logout') }}"
                            class="store-logout-form">
                            @csrf
                            <button type="submit" class="store-logout-button">
                                Keluar
                            </button>
                        </form>

                    {{-- PENYEWA --}}
                    @elseif (auth()->user()->role?->name === 'penyewa')

                        <a href="{{ url('/') }}">Beranda</a>

                        <a href="{{ route('categories.browse') }}">
                            Jelajahi Alat
                        </a>

                        <a href="{{ route('rentals.index') }}">
                            Riwayat Pengajuan
                        </a>
                        <a href="{{ route('rental-extensions.index') }}">
                            Perpanjangan Sewa
                        </a>

                        <span class="store-user">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST"
                              action="{{ route('logout') }}"
                              class="store-logout-form">
                            @csrf
                            <button type="submit" class="store-logout-button">
                                Keluar
                            </button>
                        </form>

                    {{-- PETUGAS --}}
                    @elseif (auth()->user()->role?->name === 'petugas')

                        <a href="{{ route('dashboard') }}">Dashboard</a>

                        <span class="store-user">
                            {{ auth()->user()->name }}
                        </span>

                        <form method="POST"
                            action="{{ route('logout') }}"
                            class="store-logout-form">
                            @csrf
                            <button type="submit" class="store-logout-button">
                                Keluar
                            </button>
                        </form>

                    @endif

                @endauth

            </nav>
        </div>
    </header>

    {{-- KONTEN HALAMAN --}}
    <main class="store-main">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="store-footer">
        <div class="store-footer-inner">

            <div>
                <a href="{{ url('/') }}" class="store-footer-brand">
                    🏕️ CampRent.
                </a>

                <p>
                    Teman perjalanan untuk setiap petualanganmu.
                    Sewa perlengkapan camping dengan lebih mudah.
                </p>
            </div>

            <div class="store-footer-bottom">
                <span>
                    &copy; {{ date('Y') }} CampRent.
                    All rights reserved.
                </span>

                <span>Explore More. Worry Less.</span>
            </div>

        </div>
    </footer>

</body>
</html>
