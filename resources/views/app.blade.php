<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Persewaan Alat Camping</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ url('/') }}" class="brand">⛺ CampRent</a>

            <nav class="nav-links">
                @guest
                    <a href="{{ url('/') }}">Beranda</a>
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-small">Daftar</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    {{-- Menu per role (Kategori Alat, Pengajuan Sewa, dst.) ditambahkan di sini nanti --}}
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-small btn-outline">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container main">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">&copy; {{ date('Y') }} Persewaan Alat Camping </div>
    </footer>
</body>
</html>
