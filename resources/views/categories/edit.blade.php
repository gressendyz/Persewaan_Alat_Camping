@extends('app')

@section('title', 'Edit Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Edit Kategori Alat</h1>
        <p class="page-description">Perbarui informasi kategori perlengkapan camping.</p>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            @include('categories._fields')

            <div style="display: flex; align-items: center; gap: 12px; margin-top: 20px;">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('categories.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
