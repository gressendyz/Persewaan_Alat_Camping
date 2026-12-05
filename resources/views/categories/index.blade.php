@extends('app')

@section('title', 'Kategori Alat')

@section('content')
    <h1>Kategori Alat</h1>

    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif

    <a href="{{ route('categories.create') }}">Tambah Kategori</a>

    <form method="GET" action="{{ route('categories.index') }}">
        <label for="q">Cari nama kategori</label>
        <input id="q" name="q" value="{{ $search }}" maxlength="100">
        <button type="submit">Cari</button>
        <a href="{{ route('categories.index') }}">Reset</a>
        @error('q')
            <p>{{ $message }}</p>
        @enderror
    </form>

    <table>
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Status</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->description ?? '—' }}</td>
                    <td>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('categories.edit', $category) }}">Edit</a>

                        <form method="POST" action="{{ route('categories.destroy', $category) }}"
                            onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Kategori tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->links() }}
@endsection
