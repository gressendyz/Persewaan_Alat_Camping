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
                style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
                {{ session('success') }}
            </p>
        @endif

        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
                {{ session('error') }}
            </p>
        @endif

        {{-- Kolom pencarian --}}
        <form method="GET" action="{{ route('perlengkapan.index') }}" class="inline-form"
            style="margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; max-width: 100%; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
            <input id="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="Cari kode atau nama alat..."
                style="width: 300px; max-width: 100%; margin: 0; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 8px;">
            <button type="submit" class="btn" style="margin: 0;">Cari</button>
            @if ($search)
                <a href="{{ route('perlengkapan.index') }}"
                    style="padding: 9px 4px; font-size: 14px; color: #6b7280;">Reset</a>
            @endif
        </form>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f6f3ea;">
                        <th scope="col" style="padding: 14px; white-space: nowrap;">Kode</th>
                        <th scope="col" style="padding: 14px;">Nama Alat</th>
                        <th scope="col" style="padding: 14px;">Kategori</th>
                        <th scope="col" style="padding: 14px; text-align: right; white-space: nowrap;">Tarif Harian</th>
                        <th scope="col" style="padding: 14px; text-align: center; white-space: nowrap;">
                            Stok<br>
                            <small style="font-weight: 400; color: #6b7280;">tersedia / total</small>
                        </th>
                        <th scope="col" style="padding: 14px;">Status</th>
                        <th scope="col" style="padding: 14px; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perlengkapans as $item)
                        <tr style="border-bottom: 1px solid #e5e7eb;">
                            <td style="padding: 14px; font-weight: 600; white-space: nowrap;">{{ $item->kode }}</td>
                            <td style="padding: 14px; font-weight: 600; color: #1f4d36;">{{ $item->nama }}</td>
                            <td style="padding: 14px; color: #4b5563;">
                                {{ $item->category->name ?? ($item->category->nama ?? '—') }}
                            </td>
                            <td style="padding: 14px; text-align: right; white-space: nowrap;">
                                Rp {{ number_format($item->tarif_harian, 0, ',', '.') }}
                            </td>
                            <td style="padding: 14px; text-align: center; white-space: nowrap;">
                                <span
                                    style="font-weight: 600; color: {{ $item->stok_tersedia > 0 ? '#166534' : '#b91c1c' }};">
                                    {{ $item->stok_tersedia }}
                                </span>
                                / {{ $item->stok_total }}
                            </td>
                            <td style="padding: 14px;">
                                @if ($item->is_active)
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; background: #dcfce7; color: #166534;">Aktif</span>
                                @else
                                    <span
                                        style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 13px; font-weight: 600; background: #e5e7eb; color: #374151;">Nonaktif</span>
                                @endif
                            </td>
                            <td style="padding: 14px; white-space: nowrap; text-align: right;">
                                <a href="{{ route('perlengkapan.edit', $item->id) }}"
                                    style="display: inline-block; padding: 7px 14px; border: 1px solid #2f6f4f; border-radius: 6px; background: #fff; color: #1f4d36; font-size: 13px; font-weight: 600; text-decoration: none; vertical-align: middle;">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('perlengkapan.destroy', $item->id) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus alat ini?')" class="inline-form"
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
                            <td colspan="7" style="padding: 32px; text-align: center; color: #6b7280;">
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
