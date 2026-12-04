
@extends('app')

@section('title', 'Kategori Alat')

@section('content')

@php
    $isAdmin = auth()->user()->role?->name === 'admin';
@endphp

<div class="dashboard-header">
    <h1 class="page-title">Kategori Alat</h1>
    <p class="page-description">
        Kelola kategori perlengkapan camping yang tersedia di CampRent.
    </p>
</div>

<div class="card">

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #1f4d36;">Daftar Kategori</h2>

        @if ($isAdmin)
            <a href="{{ route('kategori.create') }}"
               class="btn"
               style="text-decoration: none;">
                + Tambah Kategori
            </a>
        @endif
    </div>

    @if (session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($kategori->isEmpty())

        <div style="text-align: center; padding: 35px 10px;">
            <h3 style="color: #1f4d36;">Belum Ada Kategori</h3>
            <p style="color: #6b7280;">
                Belum ada kategori perlengkapan camping.
            </p>
        </div>

    @else

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">

                <thead>
                    <tr style="background: #f6f3ea;">
                        <th style="padding: 14px;">No.</th>
                        <th style="padding: 14px;">Nama Kategori</th>
                        <th style="padding: 14px;">Deskripsi</th>

                        @if ($isAdmin)
                            <th style="padding: 14px; text-align: center;">Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach ($kategori as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">

                            <td style="padding: 14px;">
                                {{ $loop->iteration }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $item->nama }}
                            </td>

                            <td style="padding: 14px;">
                                {{ $item->deskripsi ?? '-' }}
                            </td>

                            @if ($isAdmin)
                                <td style="padding: 14px; text-align: center; white-space: nowrap;">

                                    <a href="{{ route('kategori.edit', $item->id) }}"
                                       style="color: #2563eb; text-decoration: none; margin-right: 10px;">
                                        Edit
                                    </a>

                                    <form action="{{ route('kategori.destroy', $item->id) }}"
                                          method="POST"
                                          style="display: inline; padding: 0; margin: 0; background: none; box-shadow: none;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?')"
                                                style="background: #dc2626; color: white; border: none; padding: 7px 12px; border-radius: 6px; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            @endif

                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @endif

</div>

@endsection
