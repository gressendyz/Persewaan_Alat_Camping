{{-- Layout sementara untuk menguji login, logout, dan sesi pengguna.
     Anggota 2 akan mengerjakan layout utama dan dashboard tiap role. --}}

@extends('app')

@section('title', 'Dashboard')

@section('content')
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <p>Role: {{ auth()->user()->role?->name ?? 'Belum ditetapkan' }}</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>
@endsection
