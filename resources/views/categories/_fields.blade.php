<div style="margin-bottom: 16px;">
    <label for="name">Nama Kategori</label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $category->name ?? '') }}"
        placeholder="Contoh: Tenda"
        maxlength="100"
        required
    >

    @error('name')
        <p style="margin: 6px 0 0; color: #b91c1c;">{{ $message }}</p>
    @enderror
</div>

<div style="margin-bottom: 16px;">
    <label for="description">Deskripsi (opsional)</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        placeholder="Contoh: Tenda camping berbagai kapasitas."
        style="width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #d1d5db; border-radius: 8px;"
    >{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <p style="margin: 6px 0 0; color: #b91c1c;">{{ $message }}</p>
    @enderror
</div>

<div style="margin-bottom: 16px;">
    <label for="is_active">Status</label>

    @php
        $selectedStatus = (string) old('is_active', (int) ($category->is_active ?? true));
    @endphp

    <select id="is_active" name="is_active">
        <option value="1" @selected($selectedStatus === '1')>Aktif</option>
        <option value="0" @selected($selectedStatus === '0')>Nonaktif</option>
    </select>

    @error('is_active')
        <p style="margin: 6px 0 0; color: #b91c1c;">{{ $message }}</p>
    @enderror
</div>
