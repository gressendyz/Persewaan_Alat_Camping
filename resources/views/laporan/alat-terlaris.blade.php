@extends('app')

@section('title', 'Laporan Alat Terlaris')

@section('content')
    <h1>Laporan Alat Paling Sering Disewa</h1>

    {{-- Data contoh. Nanti blok ini dihapus, diganti data dari controller --}}
    @php
        $laporan = [
            (object) ['nama' => 'Tenda Dome', 'kali_disewa' => 12, 'total_unit' => 18],
            (object) ['nama' => 'Sleeping Bag', 'kali_disewa' => 9, 'total_unit' => 25],
        ];
    @endphp

    <table border="1" cellpadding="6">
        <tr>
            <th>No</th>
            <th>Nama alat</th>
            <th>Berapa kali disewa</th>
            <th>Total unit</th>
        </tr>

        @foreach ($laporan as $baris)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $baris->nama }}</td>
                <td>{{ $baris->kali_disewa }}</td>
                <td>{{ $baris->total_unit }}</td>
            </tr>
        @endforeach
    </table>
@endsection
