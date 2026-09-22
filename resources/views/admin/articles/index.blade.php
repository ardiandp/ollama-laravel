@extends('admin.layout')

@section('title', 'Artikel')

@section('content')
    <div class="toolbar">
        <form class="search" method="get" action="{{ route('admin.articles.index') }}">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul / isi...">
            <button type="submit" class="btn">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.articles.index') }}" class="btn">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.articles.create') }}" class="btn primary">+ Tambah Artikel</a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th style="width:40%;">Judul</th>
                    <th style="width:35%;">Ringkasan Isi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($articles as $article)
                    <tr>
                        <td>{{ $article->title }}</td>
                        <td class="muted">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 90) }}</td>
                        <td>
                            @if ($article->is_published)
                                <span class="badge active">Published</span>
                            @else
                                <span class="badge inactive">Unpublished</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn small">Edit</a>
                                <form method="post" action="{{ route('admin.articles.destroy', $article) }}"
                                      onsubmit="return confirm('Hapus artikel ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn small danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="muted">Tidak ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @include('partials.pagination', ['paginator' => $articles])
    </div>
@endsection