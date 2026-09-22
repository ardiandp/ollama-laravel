<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko ABC</title>
    @include('home._styles')
</head>
<body class="home-body">
    <header class="home-header">
        <nav class="nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="#produk">Produk</a>
            <a href="#artikel">Artikel</a>
            <a href="{{ route('home.products') }}">Semua Produk</a>
            <a href="{{ route('home.articles') }}">Semua Artikel</a>
        </nav>
        <h1>Toko ABC</h1>
        <p class="tagline">
            Satu tempat untuk belanja kebutuhan Anda. Bingung memilih? Tanyakan langsung
            kepada AI Assistant kami di pojok kanan bawah.
        </p>
        <a class="cta" href="#produk">Lihat Produk</a>
        <a class="cta secondary" href="#artikel">Baca Artikel</a>
    </header>

    <main class="home-main">
        <section class="home-section" id="produk">
            <div class="home-section-head">
                <h2>Produk Unggulan</h2>
                <a class="link-all" href="{{ route('home.products') }}">Lihat Semua Produk</a>
            </div>

            @if ($products->isNotEmpty())
                <div class="grid-products">
                    @foreach ($products as $product)
                        <article class="card-prod">
                            <div class="prod-head">
                                <h3>{{ $product->name }}</h3>
                                @if ($product->category)
                                    <span class="badge-cat">{{ $product->category }}</span>
                                @endif
                            </div>
                            <p class="desc">{{ \Illuminate\Support\Str::limit((string) $product->description, 110) }}</p>
                            <div class="prod-foot">
                                <span class="price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</span>
                                @if ($product->stock > 0)
                                    <span class="stock">Stok {{ $product->stock }}</span>
                                @else
                                    <span class="stock out">Stok habis</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="empty">Belum ada produk.</div>
            @endif
        </section>

        <section class="home-section" id="artikel">
            <div class="home-section-head">
                <h2>Artikel Terbaru</h2>
                <a class="link-all" href="{{ route('home.articles') }}">Lihat Semua Artikel</a>
            </div>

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
            @else
                <div class="empty">Belum ada artikel.</div>
            @endif
        </section>
    </main>

    <footer class="home-footer">
        &copy; {{ date('Y') }} Toko ABC &mdash; Powered by Laravel + Ollama + Qwen
    </footer>

    @include('chat._widget')
</body>
</html>