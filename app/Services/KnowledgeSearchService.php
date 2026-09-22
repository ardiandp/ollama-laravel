<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class KnowledgeSearchService
{
    public const PRODUCT_LIMIT = 8;

    public const ARTICLE_LIMIT = 5;

    protected const STOP_WORDS = [
        'ada', 'adalah', 'adanya', 'adapun', 'agak', 'agar', 'akan', 'aku',
        'anda', 'apa', 'apabila', 'apakah', 'apalagi', 'atas', 'atau', 'ataupun',
        'bagaimana', 'bagaimanakah', 'bagaimanapun', 'bagi', 'bahkan', 'bahwa',
        'bahwasanya', 'baik', 'bakal', 'banyak', 'baru', 'beberapa', 'begini',
        'beginian', 'begitu', 'begitupun', 'belakang', 'belum', 'benar', 'berada',
        'berapa', 'berapakah', 'berikut', 'bersama', 'bisa', 'boleh', 'cara',
        'dapat', 'dari', 'dekat', 'demi', 'demikian', 'dengan', 'depan', 'di',
        'dia', 'diri', 'dulu', 'gini', 'harus', 'hanya', 'hingga', 'ia', 'ialah',
        'ini', 'itu', 'jangan', 'janganlah', 'jarang', 'jika', 'jikalau', 'juga',
        'kami', 'kamu', 'kan', 'karena', 'kata', 'ke', 'kecuali', 'kembali',
        'kenapa', 'kepada', 'kerap', 'ketika', 'kini', 'kira', 'kita', 'kok',
        'kurang', 'lagi', 'lah', 'lain', 'langsung', 'lebih', 'luar', 'macam',
        'maka', 'malah', 'mana', 'masih', 'masing', 'mau', 'melainkan', 'memang',
        'menjadi', 'mengapa', 'mengenai', 'menurut', 'merasa', 'mereka', 'mesti',
        'mirip', 'misal', 'mulai', 'naik', 'namun', 'nanti', 'oleh', 'pada',
        'padahal', 'paling', 'per', 'perlu', 'pertama', 'pula', 'pun', 'ragu',
        'saja', 'saling', 'sama', 'sangat', 'satu', 'saya', 'sebagai', 'sebab',
        'sebelah', 'sebelum', 'sebenarnya', 'secara', 'sedang', 'sedikit',
        'segala', 'sehingga', 'sekarang', 'selain', 'selalu', 'selama', 'semua',
        'semuanya', 'sendiri', 'seolah', 'seorang', 'seperti', 'sering',
        'sesuatu', 'setelah', 'setiap', 'siapa', 'siapapun', 'sini', 'soal',
        'suatu', 'supaya', 'tadi', 'tahu', 'tanpa', 'tapi', 'telah', 'tentang',
        'tentu', 'tersebut', 'tidak', 'tiba', 'tuh', 'untuk', 'walau',
        'walaupun', 'ya', 'yaitu', 'yakni', 'yang',
    ];

    /**
     * Find relevant products and articles for the given question.
     *
     * @return array{products: Collection<int, Product>, articles: Collection<int, Article>, keywords: array<int, string>, context: string}
     */
    public function search(string $question): array
    {
        $keywords = $this->extractKeywords($question);

        $products = $keywords === [] ? new Collection : $this->searchProducts($keywords);
        $articles = $keywords === [] ? new Collection : $this->searchArticles($keywords);

        return [
            'products' => $products,
            'articles' => $articles,
            'keywords' => $keywords,
            'context' => $this->buildContext($products, $articles),
        ];
    }

    /**
     * Normalize a question into a list of search keywords.
     *
     * @return array<int, string>
     */
    public function extractKeywords(string $question): array
    {
        $normalized = mb_strtolower($question);
        $normalized = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $normalized) ?? '';

        $words = preg_split('/\s+/u', trim($normalized)) ?: [];

        $keywords = [];
        foreach ($words as $word) {
            if (mb_strlen($word) < 3) {
                continue;
            }

            if (in_array($word, self::STOP_WORDS, true)) {
                continue;
            }

            $keywords[] = $word;
        }

        if ($keywords === [] && $words !== []) {
            $keywords = $words;
        }

        return array_values(array_unique($keywords));
    }

    /**
     * @param  array<int, string>  $keywords
     * @return Collection<int, Product>
     */
    protected function searchProducts(array $keywords): Collection
    {
        $candidates = Product::query()
            ->where('is_active', true)
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $like = '%'.$keyword.'%';
                    $query->orWhere(function ($q) use ($like) {
                        $q->where('name', 'like', $like)
                            ->orWhere('description', 'like', $like)
                            ->orWhere('category', 'like', $like);
                    });
                }
            })
            ->limit(50)
            ->get();

        return $candidates
            ->sortByDesc(fn (Product $product) => $this->score($keywords, implode(' ', [
                $product->name,
                $product->category ?? '',
                $product->description ?? '',
            ])))
            ->take(self::PRODUCT_LIMIT)
            ->values();
    }

    /**
     * @param  array<int, string>  $keywords
     * @return Collection<int, Article>
     */
    protected function searchArticles(array $keywords): Collection
    {
        $candidates = Article::query()
            ->where('is_published', true)
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $like = '%'.$keyword.'%';
                    $query->orWhere(function ($q) use ($like) {
                        $q->where('title', 'like', $like)
                            ->orWhere('content', 'like', $like);
                    });
                }
            })
            ->limit(30)
            ->get();

        return $candidates
            ->sortByDesc(fn (Article $article) => $this->score($keywords, $article->title.' '.$article->content))
            ->take(self::ARTICLE_LIMIT)
            ->values();
    }

    /**
     * @param  array<int, string>  $keywords
     */
    protected function score(array $keywords, string $haystack): int
    {
        $haystack = mb_strtolower($haystack);
        $score = 0;

        foreach ($keywords as $keyword) {
            if (str_contains($haystack, $keyword)) {
                $score++;
            }
        }

        return $score;
    }

    /**
     * @param  Collection<int, Product>  $products
     * @param  Collection<int, Article>  $articles
     */
    protected function buildContext(Collection $products, Collection $articles): string
    {
        $lines = ['=== PRODUCTS ==='];

        if ($products->isEmpty()) {
            $lines[] = 'No matching products.';
        } else {
            $products->each(function (Product $product) use (&$lines): void {
                $lines[] = '';
                $lines[] = 'Product: '.$product->name;
                $lines[] = 'Category: '.($product->category ?? '-');
                $lines[] = 'Price: Rp'.number_format((float) $product->price, 0, ',', '.');
                $lines[] = 'Stock: '.$product->stock;
                $lines[] = 'Description: '.($product->description ?? '-');
            });
        }

        $lines[] = '';
        $lines[] = '=== ARTICLES ===';

        if ($articles->isEmpty()) {
            $lines[] = 'No matching articles.';
        } else {
            $articles->each(function (Article $article) use (&$lines): void {
                $lines[] = '';
                $lines[] = 'Title: '.$article->title;
                $lines[] = 'Content: '.$article->content;
            });
        }

        return implode("\n", $lines);
    }
}
