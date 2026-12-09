@extends('app')

@section('title', 'Catat Pengembalian')

@section('content')
    <div class="return-create">
        <header class="return-create__header">
            <div>
                <h1>Catat Pengembalian Alat</h1>
                <p>Pilih sewa, lalu catat jumlah dan kondisi alat yang dikembalikan.</p>
            </div>

            <a href="{{ route('rental-returns.index') }}" class="return-create__button">
                <span class="return-list__plus" aria-hidden="true">←</span>
                Kembali ke Daftar
            </a>
        </header>

        <section class="return-create__card" aria-label="Formulir pengembalian">
            @if ($errors->any())
                <div class="return-create__errors" role="alert">
                    <strong>Periksa kembali data pengembalian.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($activeRentals->isEmpty())
                <div class="return-create__empty">
                    <h2>Belum ada alat yang bisa dikembalikan</h2>
                    <p>Sewa akan muncul di sini setelah penyerahan alat dicatat.</p>
                </div>
            @else
                <form class="return-create__picker"
                      method="GET"
                      action="{{ route('rental-returns.create') }}">
                    <div class="return-create__field">
                        <label for="rental_id">Pilih sewa</label>

                        <select id="rental_id" name="rental_id" required>
                            <option value="">Pilih sewa</option>
                            @foreach ($activeRentals as $item)
                                <option value="{{ $item->id }}"
                                        @selected(old('rental_id', $selected?->id) == $item->id)>
                                    Sewa #{{ $item->id }} — {{ $item->user->name }}
                                    (batas kembali {{ $item->tanggal_kembali_rencana->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="return-create__button">
                        Tampilkan Alat
                    </button>
                </form>

                @if ($selected)
                    <form class="return-create__inspection"
                          method="POST"
                          action="{{ route('rental-returns.store') }}">
                        @csrf

                        <input type="hidden" name="rental_id" value="{{ $selected->id }}">

                        <div class="return-create__summary">
                            <strong>Sewa #{{ $selected->id }} — {{ $selected->user->name }}</strong>
                            <p>
                                {{ $selected->tanggal_mulai->format('d M Y') }}
                                s/d {{ $selected->tanggal_kembali_rencana->format('d M Y') }}
                            </p>
                        </div>

                        <div class="return-create__field return-create__field--compact">
                            <label for="returned_at">Tanggal dikembalikan</label>
                            <input id="returned_at" type="date" name="returned_at"
                                   value="{{ old('returned_at', now()->toDateString()) }}" required>
                        </div>

                        <section aria-labelledby="return-inspection-title">
                            <h2 id="return-inspection-title">Pemeriksaan Alat</h2>

                            <div class="return-create__table-wrap"
                                 role="region"
                                 aria-labelledby="return-inspection-title"
                                 tabindex="0">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">Alat</th>
                                            <th scope="col">Disewa</th>
                                            <th scope="col">Baik</th>
                                            <th scope="col">Rusak</th>
                                            <th scope="col">Hilang</th>
                                            <th scope="col">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($selected->details as $detail)
                                            @php
                                                $equipmentName = $detail->perlengkapan->nama ?? 'Alat dihapus';
                                            @endphp

                                            <tr>
                                                <th scope="row">{{ $equipmentName }}</th>
                                                <td>{{ $detail->jumlah }}</td>
                                                <td>
                                                    <input type="number" name="items[{{ $detail->id }}][baik]"
                                                           min="0" max="{{ $detail->jumlah }}" required
                                                           aria-label="Jumlah baik untuk {{ $equipmentName }}"
                                                           value="{{ old("items.{$detail->id}.baik", $detail->jumlah) }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="items[{{ $detail->id }}][rusak]"
                                                           min="0" max="{{ $detail->jumlah }}" required
                                                           aria-label="Jumlah rusak untuk {{ $equipmentName }}"
                                                           value="{{ old("items.{$detail->id}.rusak", 0) }}">
                                                </td>
                                                <td>
                                                    <input type="number" name="items[{{ $detail->id }}][hilang]"
                                                           min="0" max="{{ $detail->jumlah }}" required
                                                           aria-label="Jumlah hilang untuk {{ $equipmentName }}"
                                                           value="{{ old("items.{$detail->id}.hilang", 0) }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="items[{{ $detail->id }}][note]"
                                                           maxlength="255"
                                                           aria-label="Catatan untuk {{ $equipmentName }}"
                                                           value="{{ old("items.{$detail->id}.note") }}">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>

                        <div class="return-create__field return-create__field--compact">
                            <label for="damage_fee">Denda kerusakan atau kehilangan (Rp)</label>
                            <input id="damage_fee" type="number" name="damage_fee" min="0"
                                   aria-describedby="return-fee-help"
                                   value="{{ old('damage_fee', 0) }}">
                            <p id="return-fee-help" class="return-create__help">
                                Denda keterlambatan dihitung otomatis oleh sistem.
                            </p>
                        </div>

                        <div class="return-create__field">
                            <label for="note">Catatan umum</label>
                            <textarea id="note" name="note" rows="3" maxlength="1000">{{ old('note') }}</textarea>
                        </div>

                        <div class="return-create__actions">
                            <a href="{{ route('rental-returns.index') }}"
                               class="return-create__button return-create__button--outline">Batal</a>
                            <button type="submit" class="return-create__button">Simpan Pengembalian</button>
                        </div>
                    </form>
                @endif
            @endif
        </section>
    </div>
@endsection
