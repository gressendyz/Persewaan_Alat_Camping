@extends('app')

@section('title', 'Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Kategori Alat</h1>
        <p class="page-description">Lihat kategori perlengkapan camping di CampRent.</p>
    </div>

    <div class="card">
        <h2>Daftar Kategori</h2>

        @if ($categories->isEmpty())
            <p>Belum ada kategori alat yang aktif.</p>
        @else
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: #f6f3ea;">
                            <th scope="col" style="padding: 14px;">No.</th>
                            <th scope="col" style="padding: 14px;">Nama Kategori</th>
                            <th scope="col" style="padding: 14px;">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 14px;">
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>
                                <td style="padding: 14px;">{{ $category->name }}</td>
                                <td style="padding: 14px;">{{ $category->description ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        @endif
    </div>

    <p><a href="{{ route('dashboard') }}">Kembali ke Dashboard</a></p>
@endsection
