{{-- Layout sementara untuk menguji login, logout, dan sesi pengguna.
     Anggota 2 akan mengerjakan layout utama dan dashboard tiap role. --}}

@extends('app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               autocomplete="username" required>
        @error('email')
            <p>{{ $message }}</p>
        @enderror

        <label for="password">Kata sandi</label>
        <input id="password" type="password" name="password"
               autocomplete="current-password" required>
        @error('password')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai Penyewa</a></p>

@endsection
