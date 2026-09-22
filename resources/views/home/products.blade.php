<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Produk &mdash; Toko ABC</title>
    @include('home._styles')
</head>
<body class="home-body">
    <header class="home-header">
        <nav class="nav">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home.products') }}">Produk</a>
            <a href="{{ route('home.articles') }}">Artikel</a>
        </nav>
        <h1>Semua Produk</h1>
        <p class="tagline">Telusuri seluruh produk yang tersedia di Toko ABC.</p>
    </header>

    <main class="home-main">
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

            @include('partials.pagination', ['paginator' => $products])
        @else
            <div class="empty">Belum ada produk.</div>
        @endif
    </main>

    <footer class="home-footer">
        &copy; {{ date('Y') }} Toko ABC &mdash; Powered by Laravel + Ollama + Qwen
    </footer>
</body>
</html>