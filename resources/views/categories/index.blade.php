@extends('app')

@section('title', 'Kategori Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Kategori Alat</h1>
        <p class="page-description">Kelola kategori perlengkapan camping di CampRent.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Daftar Kategori</h2>
            <a href="{{ route('categories.create') }}" class="btn" style="text-decoration: none;">
                + Tambah Kategori
            </a>
        </div>

        @if (session('status'))
            <p role="status">{{ session('status') }}</p>
        @endif

        <form method="GET" action="{{ route('categories.index') }}" style="margin-bottom: 20px;">
            <label for="q">Cari nama kategori</label>
            <input id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Contoh: Tenda">
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('categories.index') }}">Reset</a>

            @error('q')
                <p>{{ $message }}</p>
            @enderror
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px;">No.</th>
                        <th scope="col" style="padding: 14px;">Nama Kategori</th>
                        <th scope="col" style="padding: 14px;">Deskripsi</th>
                        <th scope="col" style="padding: 14px;">Status</th>
                        <th scope="col" style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $categories->firstItem() + $loop->index }}</td>
                            <td style="padding: 14px;">{{ $category->name }}</td>
                            <td style="padding: 14px;">{{ $category->description ?? '—' }}</td>
                            <td style="padding: 14px;">{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td style="padding: 14px; white-space: nowrap;">
                                <a href="{{ route('categories.edit', $category) }}"
                                   style="margin-right: 10px;">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori ini?')"
                                      style="display: inline; margin: 0; padding: 0; background: none; box-shadow: none;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background: #b91c1c; color: white; border: 0; border-radius: 6px; padding: 7px 12px;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 24px; text-align: center;">
                                Kategori tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
@endsection
