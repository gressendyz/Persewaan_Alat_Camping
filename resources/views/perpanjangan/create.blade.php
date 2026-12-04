@extends('app')

@section('title', 'Ajukan Perpanjangan')

@section('content')
    <h1>Ajukan Perpanjangan Sewa</h1>

    {{-- Data contoh, nanti diganti data dari database --}}
    <p>Alat: Tenda Dome (2 unit)</p>
    <p>Harga sewa: Rp50.000 per hari per unit</p>
    <p>Batas kembali sekarang: 10 Desember 2026</p>

    <form method="POST">
        @csrf

        <p>
            <label for="tanggal_kembali_baru">Tanggal kembali baru</label>
            <input id="tanggal_kembali_baru" type="date" name="tanggal_kembali_baru" min="2026-12-11" required>
        </p>

        <p>
            <label for="metode_pembayaran_id">Metode pembayaran</label>
            <select id="metode_pembayaran_id" name="metode_pembayaran_id">
                <option value="1">Transfer Bank</option>
                <option value="2">Tunai</option>
            </select>
        </p>

        <button type="button">Ajukan (belum aktif)</button>
    </form>
@endsection
