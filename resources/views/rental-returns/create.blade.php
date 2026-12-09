@extends('app')

@section('title', 'Catat Pengembalian')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Catat Pengembalian Alat</h1>
        <p class="page-description">Pilih sewa yang alatnya dikembalikan, lalu catat kondisi tiap alat.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Formulir Pengembalian</h2>
            <a href="{{ route('rental-returns.index') }}">← Kembali ke Daftar</a>
        </div>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($activeRentals->isEmpty())
            <p>Tidak ada sewa yang sedang berjalan (status handed_over).</p>
        @else
            {{-- Langkah 1: pilih sewa --}}
            <form method="GET" action="{{ route('rental-returns.create') }}" style="margin-bottom: 24px;">
                <label for="rental_id" style="display: block; font-weight: 600; margin-bottom: 6px;">
                    Pilih sewa
                </label>
                <select id="rental_id" name="rental_id" required>
                    <option value="">-- Pilih Sewa --</option>
                    @foreach ($activeRentals as $item)
                        <option value="{{ $item->id }}" @selected(old('rental_id', $selected?->id) == $item->id)>
                            Sewa #{{ $item->id }} - {{ $item->user->name }}
                            (batas kembali {{ $item->tanggal_kembali_rencana->format('d M Y') }})
                        </option>
                    @endforeach
                </select><button type="submit" class="btn">Tampilkan Alat</button>

            </form>

            {{-- Langkah 2: isi kondisi alat --}}
            @if ($selected)
                <form method="POST" action="{{ route('rental-returns.store') }}">
                    @csrf
                    <input type="hidden" name="rental_id" value="{{ $selected->id }}">

                    <div style="background: #f6f3ea; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                        <strong>Sewa #{{ $selected->id }}</strong> - {{ $selected->user->name }}<br>
                        <small>
                            Periode {{ $selected->tanggal_mulai->format('d M Y') }}
                            s/d {{ $selected->tanggal_kembali_rencana->format('d M Y') }}
                        </small>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="returned_at" style="display: block; font-weight: 600; margin-bottom: 6px;">
                            Tanggal dikembalikan *
                        </label>
                        <input id="returned_at" type="date" name="returned_at"
                            value="{{ old('returned_at', now()->toDateString()) }}" required>
                    </div>

                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="background: #f6f3ea;">
                                    <th style="padding: 12px;">Alat</th>
                                    <th style="padding: 12px;">Disewa</th>
                                    <th style="padding: 12px;">Baik</th>
                                    <th style="padding: 12px;">Rusak</th>
                                    <th style="padding: 12px;">Hilang</th>
                                    <th style="padding: 12px;">Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selected->details as $detail)
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td style="padding: 12px;">
                                            {{ $detail->perlengkapan->nama ?? 'Alat dihapus' }}
                                        </td>
                                        <td style="padding: 12px; font-weight: 600;">{{ $detail->jumlah }}</td>
                                        <td style="padding: 12px;">
                                            <input type="number" name="items[{{ $detail->id }}][baik]" min="0"
                                                max="{{ $detail->jumlah }}" style="width: 70px;" required
                                                value="{{ old("items.{$detail->id}.baik", $detail->jumlah) }}">
                                        </td>
                                        <td style="padding: 12px;">
                                            <input type="number" name="items[{{ $detail->id }}][rusak]" min="0"
                                                max="{{ $detail->jumlah }}" style="width: 70px;" required
                                                value="{{ old("items.{$detail->id}.rusak", 0) }}">
                                        </td>
                                        <td style="padding: 12px;">
                                            <input type="number" name="items[{{ $detail->id }}][hilang]" min="0"
                                                max="{{ $detail->jumlah }}" style="width: 70px;" required
                                                value="{{ old("items.{$detail->id}.hilang", 0) }}">
                                        </td>
                                        <td style="padding: 12px;">
                                            <input type="text" name="items[{{ $detail->id }}][note]" maxlength="255"
                                                value="{{ old("items.{$detail->id}.note") }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="margin: 20px 0;">
                        <label for="damage_fee" style="display: block; font-weight: 600; margin-bottom: 6px;">
                            Denda rusak/hilang (Rp)
                        </label>
                        <input id="damage_fee" type="number" name="damage_fee" min="0"
                            value="{{ old('damage_fee', 0) }}">
                        <p style="margin: 6px 0 0; color: #6b7280; font-size: 14px;">
                            Denda keterlambatan dihitung otomatis oleh sistem.
                        </p>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="note" style="display: block; font-weight: 600; margin-bottom: 6px;">
                            Catatan umum
                        </label>
                        <textarea id="note" name="note" rows="3" maxlength="1000" style="width: 100%;">{{ old('note') }}</textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('rental-returns.index') }}" class="btn"
                            style="text-decoration: none; background: #fff; color: #1f4d36 !important; border: 1px solid #1f4d36;">Batal</a>
                        <button type="submit" class="btn">Simpan Pengembalian</button>
                    </div>
                </form>
            @endif
        @endif
    </div>
@endsection
