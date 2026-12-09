@extends('app')

@section('title', 'Edit Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Edit Kategori Alat</h1>
        <p class="page-description">Perbarui informasi kategori perlengkapan camping.</p>
    </div>

    <div class="card" style="max-width: 600px;">
        <form method="POST" action="{{ route('categories.update', $category) }}" class="inline-form"
            style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            @csrf
            @method('PUT')

            @include('categories._fields')

            <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn" style="margin: 0;">Simpan Perubahan</button>
                <a href="{{ route('categories.index') }}"
                    style="display: inline-block; padding: 9px 18px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
