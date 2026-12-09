@extends('app')

@section('title', 'Catat Serah Terima Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Catat Serah Terima Alat Baru</h1>
        <p class="page-description">Pilih penyewaan, lalu perlengkapannya akan tampil otomatis sesuai data sewa.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Formulir Handover</h2>
            <a href="{{ route('handovers.index') }}">← Kembali ke Daftar</a>
        </div>

        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                {{ session('error') }}
            </p>
        @endif

        @if ($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px;">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Langkah 1: pilih penyewaan (GET), halaman dimuat ulang dengan alat sewa tersebut --}}
        <form method="GET" action="{{ route('handovers.create') }}"
            style="margin: 0 0 20px; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            <label for="rental_id" style="display: block; font-weight: 600; margin-bottom: 6px;">
                Penyewaan (Rental) *
            </label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <select id="rental_id" name="rental_id" required style="flex: 1; min-width: 260px;"
                    onchange="this.form.submit()">
                    <option value="">-- Pilih Penyewaan --</option>
                    @foreach ($availableRentals as $rental)
                        <option value="{{ $rental->id }}"
                            {{ $selectedRental && $selectedRental->id === $rental->id ? 'selected' : '' }}>
                            {{ $rental->rental_code ?? 'Rental #' . $rental->id }}
                            @if ($rental->user)
                                - {{ $rental->user->name }}
                            @endif
                        </option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn">Tampilkan</button></noscript>
            </div>
            @if ($availableRentals->isEmpty())
                <p style="margin: 8px 0 0; color: #6b7280;">Tidak ada penyewaan yang menunggu serah terima.</p>
            @endif
        </form>

        {{-- Langkah 2: alat tampil otomatis dari detail penyewaan terpilih --}}
        @if ($selectedRental)
            <form method="POST" action="{{ route('handovers.store') }}"
                style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $selectedRental->id }}">

                <p style="margin: 0 0 16px;">
                    Penyewa: <strong>{{ $selectedRental->user->name ?? '-' }}</strong> |
                    Periode: {{ $selectedRental->tanggal_mulai?->format('d/m/Y') }}
                    - {{ $selectedRental->tanggal_kembali_rencana?->format('d/m/Y') }}
                </p>

                <div style="margin-bottom: 16px;">
                    <label for="handed_over_at" style="display: block; font-weight: 600; margin-bottom: 6px;">
                        Waktu Serah Terima *
                    </label>
                    <input id="handed_over_at" type="datetime-local" name="handed_over_at"
                        value="{{ old('handed_over_at', now()->format('Y-m-d\TH:i')) }}" required
                        style="width: 100%; max-width: 320px;">
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500;">
                        <input type="checkbox" name="identity_checked" value="1"
                            {{ old('identity_checked', true) ? 'checked' : '' }} style="width: auto; margin: 0;">
                        Identitas penyewa (KTP/SIM) sudah diperiksa dan sesuai
                    </label>
                </div>

                <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0;">

                <h3 style="margin: 0 0 16px; color: #1f4d36;">Daftar Alat yang Diserahkan</h3>

                @forelse ($details as $detail)
                    @php $alat = $perlengkapans->get($detail->perlengkapan_id); @endphp
                    <div
                        style="display: grid; grid-template-columns: 2fr 100px 120px 2fr; gap: 12px; align-items: end; padding: 16px; background: #f6f3ea; border-radius: 8px; margin-bottom: 12px;">
                        <div>
                            <span
                                style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Perlengkapan</span>
                            {{ $alat ? $alat->kode . ' - ' . $alat->nama : 'Alat tidak ditemukan' }}
                        </div>
                        <div>
                            <span
                                style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Jumlah</span>
                            {{ $detail->jumlah }}
                        </div>
                        <div>
                            <span style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Stok
                                Tersedia</span>
                            <span
                                style="{{ $alat && $alat->stok_tersedia < $detail->jumlah ? 'color: #991b1b; font-weight: 700;' : '' }}">
                                {{ $alat->stok_tersedia ?? '-' }}
                            </span>
                        </div>
                        <div>
                            <label for="note-{{ $detail->id }}"
                                style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Catatan
                                Kondisi Awal</label>
                            <input id="note-{{ $detail->id }}" type="text"
                                name="condition_notes[{{ $detail->id }}]"
                                value="{{ old('condition_notes.' . $detail->id) }}"
                                placeholder="Contoh: Baik, lengkap pasak" style="width: 100%;">
                        </div>
                    </div>
                @empty
                    <p style="color: #991b1b;">Penyewaan ini tidak memiliki detail perlengkapan.</p>
                @endforelse

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                    <a href="{{ route('handovers.index') }}" class="btn btn-outline"
                        style="text-decoration: none;">Batal</a>
                    <button type="submit" class="btn" @disabled($details->isEmpty())>Simpan Serah Terima</button>
                </div>
            </form>
        @endif
    </div>
@endsection
