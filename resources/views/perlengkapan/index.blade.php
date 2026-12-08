@extends('app')

@section('title', 'Perlengkapan Camping')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Perlengkapan Camping</h1>
        <p class="page-description">Kelola data alat camping, tarif sewa harian, dan ketersediaan stok di CampRent.</p>
    </div>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Daftar Perlengkapan</h2>
            <a href="{{ route('perlengkapan.create') }}" class="btn" style="text-decoration: none;">
                + Tambah Alat
            </a>
        </div>

        @if (session('success'))
            <p role="status"
                style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('error') }}
            </p>
        @endif

        <form method="GET" action="{{ route('perlengkapan.index') }}"
            style="margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <input id="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="Cari kode atau nama alat..." style="max-width: 320px; margin: 0;">
            <button type="submit" class="btn" style="margin: 0;">Cari</button>
            @if ($search)
                <a href="{{ route('perlengkapan.index') }}" style="margin-left: 4px;">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px;">Kode</th>
                        <th scope="col" style="padding: 14px;">Nama Alat</th>
                        <th scope="col" style="padding: 14px;">Kategori</th>
                        <th scope="col" style="padding: 14px;">Tarif Harian</th>
                        <th scope="col" style="padding: 14px;">Stok (Tersedia / Total)</th>
                        <th scope="col" style="padding: 14px;">Status</th>
                        <th scope="col" style="padding: 14px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perlengkapans as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px; font-weight: 600;">{{ $item->kode }}</td>
                            <td style="padding: 14px;">{{ $item->nama }}</td>
                            <td style="padding: 14px;">{{ $item->category->name ?? ($item->category->nama ?? '—') }}</td>
                            <td style="padding: 14px;">Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}</td>
                            <td style="padding: 14px;">{{ $item->stok_tersedia }} / {{ $item->stok_total }}</td>
                            <td style="padding: 14px;">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td style="padding: 14px; white-space: nowrap;">
                                <a href="{{ route('perlengkapan.edit', $item->id) }}" style="margin-right: 12px;">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('perlengkapan.destroy', $item->id) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus alat ini?')"
                                    style="display: inline; margin: 0; padding: 0; background: none; box-shadow: none;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        style="background: #b91c1c; color: white; border: 0; border-radius: 6px; padding: 7px 12px; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 24px; text-align: center;">
                                Belum ada data perlengkapan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $perlengkapans->links() }}
        </div>
    </div>
@endsection
