<div>
    <label for="name">Nama kategori</label>
    <input id="name" name="name"
           value="{{ old('name', $category->name ?? '') }}"
           maxlength="100" required>

    @error('name')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="description">Deskripsi (opsional)</label>
    <textarea id="description" name="description">{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <p>{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="is_active">Status</label>

    @php
        $selectedStatus = (string) old('is_active', (int) ($category->is_active ?? true));
    @endphp

    <select id="is_active" name="is_active">
        <option value="1" @selected($selectedStatus === '1')>Aktif</option>
        <option value="0" @selected($selectedStatus === '0')>Nonaktif</option>
    </select>

    @error('is_active')
        <p>{{ $message }}</p>
    @enderror
</div>
