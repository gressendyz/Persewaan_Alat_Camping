@extends('app')

@section('title', 'Ajukan Perpanjangan')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Ajukan Perpanjangan Sewa</h1>
        <p class="page-description">Pilih sewa yang ingin diperpanjang, lalu tentukan tanggal kembali baru.</p>
    </div>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; color: #1f4d36;">Formulir Perpanjangan</h2>
            <a href="{{ route('rental-extensions.index') }}">← Riwayat Perpanjangan</a>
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

        @if ($rentals->isEmpty())
            <p>Anda tidak punya sewa yang sedang berjalan.</p>
        @else
            {{-- Langkah 1: pilih sewa --}}
            <form method="GET" action="{{ route('rental-extensions.create') }}" style="margin-bottom: 24px;">
                <label for="rental_id" style="display: block; font-weight: 600; margin-bottom: 6px;">Pilih sewa</label>
                <select id="rental_id" name="rental_id" required>
                    <option value="">-- Pilih Sewa --</option>
                    @foreach ($rentals as $item)
                        <option value="{{ $item->id }}" @selected(old('rental_id', $selected?->id) == $item->id)>
                            Sewa #{{ $item->id }} (batas kembali {{ $item->tanggal_kembali_rencana->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn">Pilih</button>
            </form>

            {{-- Langkah 2: isi pengajuan --}}
            @if ($selected)
                @php
                    $biayaPerHari = $selected->details->sum(fn($d) => $d->jumlah * (float) $d->tarif_harian);
                    $maks = \App\Services\RentalExtensionService::MAKS_HARI_TAMBAHAN;
                    $minTanggal = $selected->tanggal_kembali_rencana->copy()->addDay()->toDateString();
                    $maksTanggal = $selected->tanggal_kembali_rencana->copy()->addDays($maks)->toDateString();
                @endphp

                <div style="background: #f6f3ea; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                    <strong>Sewa #{{ $selected->id }}</strong><br>
                    <small>
                        Batas kembali sekarang:
                        {{ $selected->tanggal_kembali_rencana->format('d M Y') }}
                    </small>
                    <ul style="margin: 10px 0 0; padding-left: 20px;">
                        @foreach ($selected->details as $detail)
                            <li>
                                {{ $detail->perlengkapan->nama ?? 'Alat dihapus' }}
                                × {{ $detail->jumlah }}
                                (Rp {{ number_format((float) $detail->tarif_harian, 0, ',', '.') }} / hari)
                            </li>
                        @endforeach
                    </ul>
                    <p style="margin: 10px 0 0;">
                        <strong>Biaya tambahan per hari:</strong>
                        Rp {{ number_format($biayaPerHari, 0, ',', '.') }}
                    </p>
                </div>

                <form method="POST" action="{{ route('rental-extensions.store') }}">
                    @csrf
                    <input type="hidden" name="rental_id" value="{{ $selected->id }}">

                    <div style="margin-bottom: 20px;">
                        <label for="new_end_date" style="display: block; font-weight: 600; margin-bottom: 6px;">
                            Tanggal kembali baru *
                        </label>
                        <input id="new_end_date" type="date" name="new_end_date" required min="{{ $minTanggal }}"
                            max="{{ $maksTanggal }}" value="{{ old('new_end_date') }}">
                        <p style="margin: 6px 0 0; color: #6b7280; font-size: 14px;">
                            Maksimal {{ $maks }} hari dari batas kembali sekarang.
                        </p>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="payment_method_id" style="display: block; font-weight: 600; margin-bottom: 6px;">
                            Metode pembayaran *
                        </label>
                        <select id="payment_method_id" name="payment_method_id" required>
                            <option value="">-- Pilih Metode --</option>
                            @foreach ($paymentMethods as $metode)
                                <option value="{{ $metode->id }}" @selected(old('payment_method_id') == $metode->id)>
                                    {{ $metode->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 12px;">
                        <a href="{{ route('rental-extensions.index') }}" class="btn"
                            style="text-decoration: none; background: #fff; color: #1f4d36 !important; border: 1px solid #1f4d36;">Batal</a>
                        <button type="submit" class="btn">Ajukan Perpanjangan</button>
                    </div>
                </form>
            @endif
        @endif
    </div>
@endsection
