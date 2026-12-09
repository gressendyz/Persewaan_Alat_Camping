@extends('app')

@section('title', 'Masuk')

@section('content')
    <div class="camprent-login">
        <div class="camprent-login__card">
            <div class="camprent-login__visual"
                 style="--login-photo: url('{{ asset('images/login-camping.png') }}');">
                <div class="camprent-login__copy">
                    <p class="camprent-login__headline">
                        Siapkan <span>petualanganmu.</span>
                    </p>

                    <p class="camprent-login__description">
                        Pesan perlengkapan camping dan pantau status sewamu.
                    </p>
                </div>
            </div>

            <section class="camprent-login__panel" aria-labelledby="login-title">
                <h1 id="login-title">Masuk ke CampRent</h1>

                @if (session('status'))
                    <p class="camprent-login__status" role="status">
                        {{ session('status') }}
                    </p>
                @endif

                <form class="camprent-login__form" method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="camprent-login__field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            @error('email')
                                aria-invalid="true"
                                aria-describedby="login-email-error"
                            @enderror
                            required
                        >

                        @error('email')
                            <p id="login-email-error" class="camprent-login__error">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="camprent-login__field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            @error('password')
                                aria-invalid="true"
                                aria-describedby="login-password-error"
                            @enderror
                            required
                        >

                        @error('password')
                            <p id="login-password-error" class="camprent-login__error">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button class="camprent-login__submit" type="submit">Masuk</button>
                </form>

                <p class="camprent-login__signup">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sebagai Penyewa</a>
                </p>
            </section>
        </div>
    </div>
@endsection
