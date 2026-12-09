<div style="margin-bottom: 18px;">
    <label for="name" style="display: block; margin: 0 0 6px 0; font-weight: 600; font-size: 14px;">
        Nama Kategori <span style="color: #b91c1c;">*</span>
    </label>
    <input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}"
        placeholder="Contoh: Tenda" maxlength="100" required
        style="width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;">

    @error('name')
        <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
    @enderror
</div>

<div style="margin-bottom: 18px;">
    <label for="description" style="display: block; margin: 0 0 6px 0; font-weight: 600; font-size: 14px;">
        Deskripsi <span style="font-weight: 400; color: #6b7280;">(opsional)</span>
    </label>
    <textarea id="description" name="description" rows="4" placeholder="Contoh: Tenda camping berbagai kapasitas."
        style="width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff; resize: vertical;">{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
    @enderror
</div>

<div style="margin-bottom: 18px;">
    <label for="is_active" style="display: block; margin: 0 0 6px 0; font-weight: 600; font-size: 14px;">
        Status
    </label>

    @php
        $selectedStatus = (string) old('is_active', (int) ($category->is_active ?? true));
    @endphp

    <select id="is_active" name="is_active"
        style="width: 100%; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; font: inherit; background: #fff;">
        <option value="1" @selected($selectedStatus === '1')>Aktif</option>
        <option value="0" @selected($selectedStatus === '0')>Nonaktif</option>
    </select>
    <small style="display: block; margin-top: 6px; color: #6b7280;">
        Kategori yang nonaktif tidak ditampilkan kepada penyewa.
    </small>

    @error('is_active')
        <p style="margin: 6px 0 0; color: #b91c1c; font-size: 14px;">{{ $message }}</p>
    @enderror
</div>
