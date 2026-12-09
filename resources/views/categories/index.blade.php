@extends('app')

@section('title', 'Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Kategori Alat</h1>
        <p class="page-description">Kelola kategori perlengkapan camping di CampRent.</p>
    </div>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Daftar Kategori</h2>
            <a href="{{ route('categories.create') }}" class="btn" style="text-decoration: none;">
                + Tambah Kategori
            </a>
        </div>

        @if (session('status'))
            <p role="status"
                style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
                {{ session('status') }}
            </p>
        @endif

        {{-- Kolom pencarian --}}
        <form method="GET" action="{{ route('categories.index') }}" class="inline-form"
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px; margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            <label for="q" style="margin: 0; font-weight: 600; font-size: 14px;">Cari nama kategori</label>
            <input id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Contoh: Tenda"
                style="width: 240px; max-width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            <button type="submit" class="btn" style="margin: 0;">Cari</button>
            <a href="{{ route('categories.index') }}" style="padding: 9px 4px; font-size: 14px; color: #6b7280;">Reset</a>

            @error('q')
                <p style="width: 100%; margin: 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
            @enderror
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px; width: 60px;">No.</th>
                        <th scope="col" style="padding: 14px;">Nama Kategori</th>
                        <th scope="col" style="padding: 14px;">Deskripsi</th>
                        <th scope="col" style="padding: 14px;">Status</th>
                        <th scope="col" style="padding: 14px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $categories->firstItem() + $loop->index }}</td>
                            <td style="padding: 14px; font-weight: 600; color: #1f4d36;">{{ $category->name }}</td>
                            <td style="padding: 14px; color: #4b5563;">{{ $category->description ?? '—' }}</td>
                            <td style="padding: 14px;">
                                @if ($category->is_active)
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; background: #dcfce7; color: #166534;">Aktif</span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; background: #e5e7eb; color: #374151;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding: 14px; white-space: nowrap; text-align: right;">
                                <a href="{{ route('categories.edit', $category) }}"
                                    style="display: inline-block; padding: 7px 14px; border: 1px solid #2f6f4f; border-radius: 6px; background: #fff; color: #1f4d36; font-size: 13px; font-weight: 600; text-decoration: none; vertical-align: middle;">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                    onsubmit="return confirm('Hapus kategori ini?')" class="inline-form"
                                    style="display: inline; margin: 0 0 0 6px; padding: 0; background: none; box-shadow: none; max-width: none;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="margin: 0; background: #b91c1c; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; vertical-align: middle;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 32px; text-align: center; color: #6b7280;">
                                Kategori tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">{{ $categories->links() }}</div>
    </div>
@endsection
