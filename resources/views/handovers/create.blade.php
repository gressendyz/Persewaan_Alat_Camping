@extends('app')

@section('title', 'Catat Serah Terima Alat')

@section('content')
    @php
        $inputStyle =
            'padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;';
        $smallLabel = 'display: block; font-size: 13px; font-weight: 600; color: #4b5563; margin: 0 0 4px 0;';
    @endphp

    <div class="dashboard-header">
        <h1 class="page-title">Catat Serah Terima Alat Baru</h1>
        <p class="page-description">Pilih penyewaan, lalu perlengkapannya akan tampil otomatis sesuai data sewa.</p>
    </div>

    <div class="card">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Formulir Handover</h2>
            <a href="{{ route('handovers.index') }}"
                style="display: inline-block; padding: 8px 16px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                ← Kembali ke Daftar
            </a>
        </div>

        @if (session('error'))
            <p role="alert"
                style="background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin: 0 0 16px 0;">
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
        <form method="GET" action="{{ route('handovers.create') }}" class="inline-form"
            style="margin: 0 0 20px 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            <label for="rental_id" style="display: block; font-weight: 600; font-size: 14px; margin: 0 0 6px 0;">
                Langkah 1: Pilih Penyewaan <span style="color: #b91c1c;">*</span>
            </label>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                <select id="rental_id" name="rental_id" required onchange="this.form.submit()"
                    style="{{ $inputStyle }} flex: 1; min-width: 260px; max-width: 520px;">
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
                <noscript><button type="submit" class="btn" style="margin: 0;">Tampilkan</button></noscript>
            </div>
            @if ($availableRentals->isEmpty())
                <p style="margin: 8px 0 0; color: #6b7280;">Tidak ada penyewaan yang menunggu serah terima.</p>
            @endif
        </form>

        {{-- Langkah 2: alat tampil otomatis dari detail penyewaan terpilih --}}
        @if ($selectedRental)
            <form method="POST" action="{{ route('handovers.store') }}" class="inline-form"
                style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
                @csrf
                <input type="hidden" name="rental_id" value="{{ $selectedRental->id }}">

                <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 0 0 20px 0;">

                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; background: #f6f3ea; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <div>
                        <span style="{{ $smallLabel }}">Penyewa</span>
                        <strong>{{ $selectedRental->user->name ?? '-' }}</strong>
                    </div>
                    <div>
                        <span style="{{ $smallLabel }}">Periode Sewa</span>
                        <strong>
                            {{ $selectedRental->tanggal_mulai?->format('d/m/Y') }}
                            - {{ $selectedRental->tanggal_kembali_rencana?->format('d/m/Y') }}
                        </strong>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label for="handed_over_at"
                        style="display: block; font-weight: 600; font-size: 14px; margin: 0 0 6px 0;">
                        Waktu Serah Terima <span style="color: #b91c1c;">*</span>
                    </label>
                    <input id="handed_over_at" type="datetime-local" name="handed_over_at"
                        value="{{ old('handed_over_at', now()->format('Y-m-d\TH:i')) }}" required
                        style="{{ $inputStyle }} width: 100%; max-width: 320px;">
                </div>

                <div style="margin-bottom: 24px;">
                    <label
                        style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500; margin: 0;">
                        <input type="checkbox" name="identity_checked" value="1"
                            {{ old('identity_checked', true) ? 'checked' : '' }}
                            style="width: auto; margin: 0; padding: 0;">
                        Identitas penyewa (KTP/SIM) sudah diperiksa dan sesuai
                    </label>
                </div>

                <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0;">

                <h3 style="margin: 0 0 16px 0; color: #1f4d36;">Langkah 2: Daftar Alat yang Diserahkan</h3>

                @forelse ($details as $detail)
                    @php
                        $alat = $perlengkapans->get($detail->perlengkapan_id);
                        $stokKurang = $alat && $alat->stok_tersedia < $detail->jumlah;
                    @endphp
                    <div
                        style="display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end; padding: 16px; background: #f6f3ea; border-radius: 8px; margin-bottom: 12px;">
                        <div style="flex: 2 1 220px;">
                            <span style="{{ $smallLabel }}">Perlengkapan</span>
                            <strong style="color: #1f4d36;">
                                {{ $alat ? $alat->kode . ' - ' . $alat->nama : 'Alat tidak ditemukan' }}
                            </strong>
                        </div>
                        <div style="flex: 0 0 80px;">
                            <span style="{{ $smallLabel }}">Jumlah</span>
                            <strong>{{ $detail->jumlah }}</strong>
                        </div>
                        <div style="flex: 0 0 130px;">
                            <span style="{{ $smallLabel }}">Stok Tersedia</span>
                            <strong style="{{ $stokKurang ? 'color: #b91c1c;' : 'color: #166534;' }}">
                                {{ $alat->stok_tersedia ?? '-' }}
                            </strong>
                            @if ($stokKurang)
                                <small style="display: block; color: #b91c1c;">Stok tidak cukup</small>
                            @endif
                        </div>
                        <div style="flex: 2 1 220px;">
                            <label for="note-{{ $detail->id }}" style="{{ $smallLabel }}">Catatan Kondisi Awal</label>
                            <input id="note-{{ $detail->id }}" type="text"
                                name="condition_notes[{{ $detail->id }}]"
                                value="{{ old('condition_notes.' . $detail->id) }}"
                                placeholder="Contoh: Baik, lengkap pasak" style="{{ $inputStyle }} width: 100%;">
                        </div>
                    </div>
                @empty
                    <p style="color: #991b1b;">Penyewaan ini tidak memiliki detail perlengkapan.</p>
                @endforelse

                <div style="display: flex; justify-content: flex-end; align-items: center; gap: 12px; margin-top: 24px;">
                    <a href="{{ route('handovers.index') }}"
                        style="display: inline-block; padding: 9px 18px; border: 1px solid #2f6f4f; border-radius: 8px; background: #fff; color: #1f4d36; font-size: 14px; font-weight: 600; text-decoration: none;">
                        Batal
                    </a>
                    <button type="submit" class="btn" style="margin: 0;" @disabled($details->isEmpty())>
                        Simpan Serah Terima
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
