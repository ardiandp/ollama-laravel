@php
    $product = $product ?? null;
@endphp

@if ($errors->any())
    <div class="flash error">
        <ul style="margin:0;padding-left:18px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-group">
    <label for="name">Nama Produk</label>
    <input type="text" id="name" name="name" value="{{ old('name', $product?->name) }}" required autofocus>
    @error('name')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="category">Kategori</label>
        <input type="text" id="category" name="category" value="{{ old('category', $product?->category) }}" placeholder="Contoh: Laptop">
        @error('category')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="price">Harga (Rp)</label>
        <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $product?->price) }}" required>
        @error('price')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="stock">Stok</label>
        <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product?->stock) }}" required>
        @error('stock')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="checkbox">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $product?->is_active ?? true))>
            Produk aktif
        </label>
    </div>
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" placeholder="Deskripsi produk (opsional)">{{ old('description', $product?->description) }}</textarea>
    @error('description')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="actions" style="margin-top:8px;">
    <button type="submit" class="btn primary">{{ $buttonLabel }}</button>
    <a href="{{ $cancelRoute }}" class="btn">Batal</a>
</div>