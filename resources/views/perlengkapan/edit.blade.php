@extends('app')

@section('title', 'Edit Perlengkapan')

@section('content')
    @php
        $labelStyle = 'display: block; margin: 0 0 6px 0; font-weight: 600; font-size: 14px;';
        $inputStyle =
            'width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;';
    @endphp

    <div class="dashboard-header">
        <h1 class="page-title">Edit Perlengkapan</h1>
        <p class="page-description">Perbarui data alat camping, tarif, dan stok.</p>
    </div>

    <div class="card" style="max-width: 700px;">
        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('perlengkapan.update', $perlengkapan->id) }}" method="POST" class="inline-form"
            style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 18px;">
                <label for="kategori_id" style="{{ $labelStyle }}">Kategori Alat <span
                        style="color: #b91c1c;">*</span></label>
                <select id="kategori_id" name="kategori_id" required style="{{ $inputStyle }}">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('kategori_id', $perlengkapan->kategori_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama ?? $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px;">
                <div>
                    <label for="kode" style="{{ $labelStyle }}">Kode Alat <span
                            style="color: #b91c1c;">*</span></label>
                    <input id="kode" type="text" name="kode" value="{{ old('kode', $perlengkapan->kode) }}"
                        required style="{{ $inputStyle }}">
                </div>
                <div>
                    <label for="nama" style="{{ $labelStyle }}">Nama Alat <span
                            style="color: #b91c1c;">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $perlengkapan->nama) }}"
                        required style="{{ $inputStyle }}">
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label for="deskripsi" style="{{ $labelStyle }}">
                    Deskripsi <span style="font-weight: 400; color: #6b7280;">(opsional)</span>
                </label>
                <textarea id="deskripsi" name="deskripsi" rows="3" style="{{ $inputStyle }} resize: vertical;">{{ old('deskripsi', $perlengkapan->deskripsi) }}</textarea>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 18px;">
                <div>
                    <label for="stok_total" style="{{ $labelStyle }}">Stok Total <span
                            style="color: #b91c1c;">*</span></label>
                    <input id="stok_total" type="number" name="stok_total"
                        value="{{ old('stok_total', $perlengkapan->stok_total) }}" min="0" required
                        style="{{ $inputStyle }}">
                </div>
                <div>
                    <label for="stok_tersedia" style="{{ $labelStyle }}">Stok Tersedia <span
                            style="color: #b91c1c;">*</span></label>
                    <input id="stok_tersedia" type="number" name="stok_tersedia"
                        value="{{ old('stok_tersedia', $perlengkapan->stok_tersedia) }}" min="0" required
                        style="{{ $inputStyle }}">
                </div>
                <div>
                    <label for="tarif_harian" style="{{ $labelStyle }}">Tarif Harian (Rp) <span
                            style="color: #b91c1c;">*</span></label>
                    <input id="tarif_harian" type="number" name="tarif_harian"
                        value="{{ old('tarif_harian', $perlengkapan->tarif_harian) }}" min="0" required
                        style="{{ $inputStyle }}">
                </div>
            </div>

            <div style="margin-bottom: 18px; display: flex; align-items: center; gap: 8px;">
                <input id="is_active" type="checkbox" name="is_active" value="1"
                    {{ old('is_active', $perlengkapan->is_active) ? 'checked' : '' }}
                    style="width: auto; margin: 0; padding: 0;">
                <label for="is_active" style="margin: 0; font-weight: 500;">Aktif (tersedia untuk disewa)</label>
            </div>

            <div style="display: flex; align-items: center; gap: 12px; margin-top: 24px;">
                <button type="submit" class="btn" style="margin: 0;">Simpan Perubahan</button>
                <a href="{{ route('perlengkapan.index') }}"
                    style="display: inline-block; padding: 9px 18px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
