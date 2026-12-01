@extends('app')

@section('title', 'Daftar Akun Penyewa')

@section('content')
    <h1>Daftar Akun Penyewa</h1>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <div>
            <label for="name">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   autocomplete="username" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password"
                   autocomplete="new-password" minlength="8" required>
            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Konfirmasi kata sandi</label>
            <input id="password_confirmation" type="password"
                   name="password_confirmation" autocomplete="new-password" required>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
