@extends('app')

@section('content')
    <div class="container py-4">
        <h3 class="mb-3">Edit Perlengkapan</h3>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perlengkapan.update', $perlengkapan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategori Alat</label>
                <select name="kategori_id" class="form-select" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('kategori_id', $perlengkapan->kategori_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama ?? $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Alat</label>
                <input type="text" name="kode" class="form-control" value="{{ old('kode', $perlengkapan->kode) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Alat</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $perlengkapan->nama) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $perlengkapan->deskripsi) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Total</label>
                    <input type="number" name="stok_total" class="form-control"
                        value="{{ old('stok_total', $perlengkapan->stok_total) }}" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok Tersedia</label>
                    <input type="number" name="stok_tersedia" class="form-control"
                        value="{{ old('stok_tersedia', $perlengkapan->stok_tersedia) }}" min="0" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tarif Harian (Rp)</label>
                    <input type="number" name="tarif_harian" class="form-control"
                        value="{{ old('tarif_harian', $perlengkapan->tarif_harian) }}" min="0" required>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                    {{ old('is_active', $perlengkapan->is_active) ? 'checked' : '' }}>
                <label class="form-check-label" for="is_active">Aktif</label>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('perlengkapan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
