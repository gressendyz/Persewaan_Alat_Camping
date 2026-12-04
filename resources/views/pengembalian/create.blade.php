@extends('app')

@section('title', 'Catat Pengembalian')

@section('content')
    <h1>Catat Pengembalian Alat</h1>

    {{-- Data contoh, nanti diganti data dari database --}}
    <p>Penyewa: Penyewa Demo</p>
    <p>Batas kembali: 10 Desember 2026</p>

    <form method="POST">
        @csrf

        <p>
            <label for="tanggal_kembali">Tanggal dikembalikan</label>
            <input id="tanggal_kembali" type="date" name="tanggal_kembali" required>
        </p>

        <table border="1" cellpadding="6">
            <tr>
                <th>Alat</th>
                <th>Disewa</th>
                <th>Baik</th>
                <th>Rusak</th>
                <th>Hilang</th>
            </tr>
            <tr>
                <td>Tenda Dome</td>
                <td>2</td>
                <td><input type="number" name="jumlah_baik" min="0" max="2" value="2"></td>
                <td><input type="number" name="jumlah_rusak" min="0" max="2" value="0"></td>
                <td><input type="number" name="jumlah_hilang" min="0" max="2" value="0"></td>
            </tr>
        </table>

        <p>
            <label for="denda_kerusakan">Denda rusak/hilang (Rp)</label>
            <input id="denda_kerusakan" type="number" name="denda_kerusakan" min="0" value="0">
        </p>

        <button type="button">Simpan (belum aktif)</button>
    </form>
@endsection
