@extends('app')

@section('title', 'Persetujuan Perpanjangan')

@section('content')
    <h1>Persetujuan Perpanjangan Sewa</h1>

    {{-- Data contoh, nanti diganti data dari database --}}
    <table border="1" cellpadding="6">
        <tr>
            <th>Penyewa</th>
            <th>Batas lama</th>
            <th>Batas baru</th>
            <th>Biaya tambahan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <tr>
            <td>Penyewa Demo</td>
            <td>10 Desember 2026</td>
            <td>12 Desember 2026</td>
            <td>Rp200.000</td>
            <td>Diajukan</td>
            <td>
                <button type="button">Setujui</button>
                <button type="button">Tolak</button>
            </td>
        </tr>
    </table>
@endsection
