
@extends('app')

@section('title', 'Edit Kategori')

@section('content')
<div class="dashboard-header">
    <h1 class="page-title">Edit Kategori Alat</h1>
    <p class="page-description">
        Perbarui informasi kategori perlengkapan camping.
    </p>
</div>

<div class="card">
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nama">Nama Kategori</label>
        <input
            type="text"
            id="nama"
            name="nama"
            value="{{ old('nama', $kategori->nama) }}"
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
        >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

        @error('deskripsi')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('kategori.index') }}" style="margin-left: 12px;">
            Kembali
        </a>
    </form>
</div>
@endsection
