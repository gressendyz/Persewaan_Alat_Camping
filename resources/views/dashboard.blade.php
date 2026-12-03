@extends('app')

@section('title', 'Dashboard')

@section('content')
    @php
        $roleName = strtolower(auth()->user()->role?->name ?? '');
    @endphp

    <h1>Halo, {{ auth()->user()->name }}</h1>

    @switch($roleName)
        @case('admin')
            @include('dashboards.admin')
            @break

        @case('petugas')
            @include('dashboards.petugas')
            @break

        @case('penyewa')
            @include('dashboards.penyewa')
            @break

        @default
            <div class="card">
                <p>Role akun ini belum dikenali: <strong>{{ auth()->user()->role?->name ?? 'belum ditetapkan' }}</strong></p>
            </div>
    @endswitch
@endsection
