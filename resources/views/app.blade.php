
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Beranda') | CampRent</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    {{-- Navbar --}}
    <header class="navbar">
        <div class="container navbar-inner">

            <a href="{{ url('/') }}" class="brand">
                ⛺ CampRent
            </a>

            <nav class="nav-links">

                {{-- Menu Guest --}}
                @guest
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-small">
                        Daftar
                    </a>
                @endguest

                {{-- Menu User yang sudah Login --}}
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>

                    <span class="user-name">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST"
                          action="{{ route('logout') }}"
                          class="inline-form">
                        @csrf

                        <button type="submit" class="btn btn-small btn-outline">
                            Keluar
                        </button>
                    </form>
                @endauth

            </nav>
        </div>
    </header>

    {{-- Konten Halaman --}}
    <main class="container main">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container">
            <p>
                &copy; {{ date('Y') }} CampRent.
                Persewaan Perlengkapan Camping.
            </p>
        </div>
    </footer>

</body>
</html>
