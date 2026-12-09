@extends('app')

@section('title', 'Daftar Akun Penyewa')

@section('content')
    <div class="camprent-login">
        <div class="camprent-login__card">
            <div class="camprent-login__visual"
                 style="--login-photo: url('{{ asset('images/login-camping.png') }}');">
                <div class="camprent-login__copy">
                    <p class="camprent-login__headline">
                        Mulai <span>petualanganmu.</span>
                    </p>

                    <p class="camprent-login__description">
                        Buat akun untuk mengajukan sewa perlengkapan camping.
                    </p>
                </div>
            </div>

            <section class="camprent-login__panel" aria-labelledby="register-title">
                <h1 id="register-title">Daftar Akun Penyewa</h1>

                @if (session('status'))
                    <p class="camprent-login__status" role="status">
                        {{ session('status') }}
                    </p>
                @endif

                <form class="camprent-login__form" method="POST" action="{{ route('register.store') }}">
                    @csrf

                    <div class="camprent-login__field">
                        <label for="name">Nama lengkap</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            @error('name')
                                aria-invalid="true"
                                aria-describedby="register-name-error"
                            @enderror
                            required
                        >

                        @error('name')
                            <p id="register-name-error" class="camprent-login__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="camprent-login__field">
                        <label for="email">Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            @error('email')
                                aria-invalid="true"
                                aria-describedby="register-email-error"
                            @enderror
                            required
                        >

                        @error('email')
                            <p id="register-email-error" class="camprent-login__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="camprent-login__field">
                        <label for="password">Kata sandi</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="new-password"
                            @error('password')
                                aria-invalid="true"
                                aria-describedby="register-password-error"
                            @enderror
                            required
                        >

                        @error('password')
                            <p id="register-password-error" class="camprent-login__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="camprent-login__field">
                        <label for="password_confirmation">Konfirmasi kata sandi</label>
                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            type="password"
                            autocomplete="new-password"
                            @error('password_confirmation')
                                aria-invalid="true"
                                aria-describedby="register-confirmation-error"
                            @enderror
                            required
                        >

                        @error('password_confirmation')
                            <p id="register-confirmation-error" class="camprent-login__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button class="camprent-login__submit" type="submit">Daftar</button>
                </form>

                <p class="camprent-login__signup">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                </p>
            </section>
        </div>
    </div>
@endsection
