<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Artikel &mdash; Toko ABC</title>
    @include('home._styles')
</head>
<body class="home-body">
    <header class="home-header">
        <nav class="nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home.products') }}">Produk</a>
            <a href="{{ route('home.articles') }}">Artikel</a>
        </nav>
        <h1>Semua Artikel</h1>
        <p class="tagline">Bacaan menarik dan informatif dari Toko ABC.</p>
    </header>

    <main class="home-main">
        @if ($articles->isNotEmpty())
            <div class="grid-articles">
                @foreach ($articles as $article)
                    <article class="card-art">
                        <h3>{{ $article->title }}</h3>
                        <div class="art-meta">{{ $article->created_at->format('d M Y') }}</div>
                        <p class="desc">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}</p>
                    </article>
                @endforeach
            </div>

            @include('partials.pagination', ['paginator' => $articles])
        @else
            <div class="empty">Belum ada artikel.</div>
        @endif
    </main>

    <footer class="home-footer">
        &copy; {{ date('Y') }} Toko ABC &mdash; Powered by Laravel + Ollama + Qwen
    </footer>
</body>
</html>