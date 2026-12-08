@extends('app')

@section('title', 'Catat Serah Terima Alat')

@section('content')
    <div class="dashboard-header">
        <h1 class="page-title">Catat Serah Terima Alat Baru</h1>
        <p class="page-description">Isi formulir penyerahan perlengkapan dan verifikasi identitas penyewa.</p>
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

        <form method="POST" action="{{ route('handovers.store') }}"
            style="margin: 0; padding: 0; background: none; box-shadow: none; max-width: 100%;">
            @csrf

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 16px;">
                <div>
                    <label for="rental_id" style="display: block; font-weight: 600; margin-bottom: 6px;">
                        ID Penyewaan (Rental ID) *
                    </label>
                    @if ($availableRentals->isNotEmpty())
                        <select id="rental_id" name="rental_id" required style="width: 100%;">
                            <option value="">-- Pilih Penyewaan --</option>
                            @foreach ($availableRentals as $rental)
                                <option value="{{ $rental->id }}" {{ old('rental_id') == $rental->id ? 'selected' : '' }}>
                                    {{ $rental->rental_code ?? 'Rental #' . $rental->id }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input id="rental_id" type="number" name="rental_id" value="{{ old('rental_id') }}" min="1"
                            required placeholder="Contoh: 1" style="width: 100%;">
                    @endif
                </div>

                <div>
                    <label for="handed_over_at" style="display: block; font-weight: 600; margin-bottom: 6px;">
                        Waktu Serah Terima *
                    </label>
                    <input id="handed_over_at" type="datetime-local" name="handed_over_at"
                        value="{{ old('handed_over_at', now()->format('Y-m-d\TH:i')) }}" required style="width: 100%;">
                </div>
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; font-weight: 500;">
                    <input type="checkbox" name="identity_checked" value="1"
                        {{ old('identity_checked', true) ? 'checked' : '' }} style="width: auto; margin: 0;">
                    Identitas penyewa (KTP/SIM) sudah diperiksa dan sesuai
                </label>
            </div>

            <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0;">

            <div
                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px;">
                <h3 style="margin: 0; color: #1f4d36;">Daftar Alat yang Diserahkan</h3>
                <button type="button" onclick="tambahBarisAlat()"
                    style="background: #f6f3ea; color: #1f4d36; border: 1px solid #1f4d36; border-radius: 6px; padding: 8px 14px; font-weight: 600; cursor: pointer;">
                    + Tambah Baris Alat
                </button>
            </div>

            <div id="daftar-item">
                <div class="item-row"
                    style="display: grid; grid-template-columns: 120px 2fr 100px 2fr; gap: 12px; padding: 16px; background: #f6f3ea; border-radius: 8px; margin-bottom: 12px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Detail
                            ID</label>
                        <input type="number" name="items[0][rental_detail_id]" min="1" value="1" required
                            style="width: 100%;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Perlengkapan
                            *</label>
                        <select name="items[0][item_id]" required style="width: 100%;">
                            <option value="">-- Pilih Alat --</option>
                            @foreach ($perlengkapans as $alat)
                                <option value="{{ $alat->id }}">
                                    {{ $alat->kode }} - {{ $alat->nama }} (Stok: {{ $alat->stok_tersedia }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Jumlah
                            *</label>
                        <input type="number" name="items[0][quantity]" min="1" value="1" required
                            style="width: 100%;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 4px;">Catatan
                            Kondisi Awal</label>
                        <input type="text" name="items[0][condition_note]" placeholder="Contoh: Baik, lengkap pasak"
                            style="width: 100%;">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 24px;">
                <a href="{{ route('handovers.index') }}" class="btn btn-outline" style="text-decoration: none;">Batal</a>
                <button type="submit" class="btn">Simpan Serah Terima</button>
            </div>
        </form>
    </div>

    <script>
        let rowIndex = 1;

        function tambahBarisAlat() {
            const container = document.getElementById('daftar-item');
            const firstRow = container.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input, select').forEach(el => {
                el.name = el.name.replace(/\[\d+\]/, `[${rowIndex}]`);
                if (el.tagName === 'SELECT') el.selectedIndex = 0;
                else if (el.name.includes('rental_detail_id')) el.value = rowIndex + 1;
                else if (el.name.includes('quantity')) el.value = 1;
                else el.value = '';
            });

            container.appendChild(newRow);
            rowIndex++;
        }
    </script>
@endsection
