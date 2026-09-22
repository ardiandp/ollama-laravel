@php
    $article = $article ?? null;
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
    <label for="title">Judul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $article?->title) }}" required autofocus>
    @error('title')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="content">Isi Artikel</label>
    <textarea id="content" name="content" style="min-height:220px;" required>{{ old('content', $article?->content) }}</textarea>
    @error('content')
        <div class="error">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label class="checkbox">
        <input type="hidden" name="is_published" value="0">
        <input type="checkbox" id="is_published" name="is_published" value="1"
               @checked(old('is_published', $article?->is_published ?? true))>
        Artikel dipublikasikan
    </label>
</div>

<div class="actions" style="margin-top:8px;">
    <button type="submit" class="btn primary">{{ $buttonLabel }}</button>
    <a href="{{ $cancelRoute }}" class="btn">Batal</a>
</div>