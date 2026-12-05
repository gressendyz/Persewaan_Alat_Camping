@extends('app')

@section('title', 'Tambah Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Tambah Kategori Alat</h1>
        <p class="page-description">Tambahkan kategori perlengkapan camping baru.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            @include('categories._fields')

            <div style="display: flex; align-items: center; gap: 12px; margin-top: 20px;">
                <button type="submit" class="btn">Simpan Kategori</button>
                <a href="{{ route('categories.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
