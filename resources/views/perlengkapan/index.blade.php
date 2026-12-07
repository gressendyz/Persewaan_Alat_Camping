@extends('app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Kelola Perlengkapan Camping</h3>
            <a href="{{ route('perlengkapan.create') }}" class="btn btn-primary">+ Tambah Alat</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('perlengkapan.index') }}" class="mb-3 d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                placeholder="Cari kode atau nama perlengkapan...">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($search)
                <a href="{{ route('perlengkapan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Tarif Harian</th>
                        <th>Stok (Tersedia / Total)</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perlengkapans as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->category->nama ?? ($item->category->name ?? '-') }}</td>
                            <td>Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}</td>
                            <td>{{ $item->stok_tersedia }} / {{ $item->stok_total }}</td>
                            <td>
                                <span class="badge {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('perlengkapan.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('perlengkapan.destroy', $item->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus alat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data perlengkapan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $perlengkapans->links() }}
    </div>
@endsection
