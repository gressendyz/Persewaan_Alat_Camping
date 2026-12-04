
@extends('app')

@section('title', 'Tambah Kategori')

@section('content')

<div class="dashboard-header">
    <h1 class="page-title">Tambah Kategori Alat</h1>
    <p class="page-description">
        Tambahkan kategori perlengkapan camping baru.
    </p>
</div>

<div class="card">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf

        <label for="nama">Nama Kategori</label>
        <input
            type="text"
            id="nama"
            name="nama"
            value="{{ old('nama') }}"
            placeholder="Contoh: Tenda"
            required
        >

        @error('nama')
            <p>{{ $message }}</p>
        @enderror

        <label for="deskripsi">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;"
            placeholder="Masukkan deskripsi kategori"
        >{{ old('deskripsi') }}</textarea>

        @error('deskripsi')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Simpan Kategori</button>

        <a href="{{ route('kategori.index') }}" style="margin-left: 12px;">
            Kembali
        </a>
    </form>
</div>

@endsection
