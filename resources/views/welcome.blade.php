@extends('app')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <h1>Sewa Perlengkapan Camping dengan Mudah</h1>
        <p>Tenda, carrier, sleeping bag, kompor, dan perlengkapan outdoor lainnya. Ajukan sewa online, tanpa antre.</p>

        @guest
            <a href="{{ route('register') }}" class="btn">Daftar Sekarang</a>
            <a href="{{ route('login') }}" style="margin-left:12px;">Sudah punya akun? Masuk</a>
        @endguest
        @auth
            <a href="{{ route('dashboard') }}" class="btn">Ke Dashboard</a>
        @endauth
    </section>

    <section class="features">
        <div class="card">
            <h3>Pilih Perlengkapan</h3>
            <p>Lihat berbagai kategori alat camping yang tersedia untuk disewa.</p>
        </div>
        <div class="card">
            <h3>Ajukan Sewa</h3>
            <p>Isi pengajuan sewa secara online dan pantau statusnya kapan saja.</p>
        </div>
        <div class="card">
            <h3>Bayar &amp; Ambil</h3>
            <p>Lakukan pembayaran dengan metode pilihanmu, lalu ambil alat di tempat.</p>
        </div>
    </section>
@endsection
