<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Product;
use App\Services\KnowledgeSearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KnowledgeSearchServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_returns_a_product_found_by_name(): void
    {
        Product::create([
            'name' => 'ASUS Vivobook 15',
            'slug' => 'asus-vivobook-15',
            'description' => 'Laptop untuk kuliah dan bekerja.',
            'price' => 8500000,
            'stock' => 10,
            'category' => 'Laptop',
        ]);

        $result = app(KnowledgeSearchService::class)->search('Ada laptop ASUS?');

        $this->assertNotEmpty($result['products']);
        $this->assertSame('ASUS Vivobook 15', $result['products'][0]->name);
        $this->assertStringContainsString('ASUS Vivobook 15', $result['context']);
    }

    public function test_returns_an_article_found_by_title_or_content(): void
    {
        Article::create([
            'title' => 'Rekomendasi Laptop untuk Mahasiswa',
            'slug' => 'rekomendasi-laptop-untuk-mahasiswa',
            'content' => 'Artikel ini membahas pilihan laptop yang cocok untuk kebutuhan mahasiswa.',
            'is_published' => true,
        ]);

        $result = app(KnowledgeSearchService::class)->search('Cari artikel rekomendasi mahasiswa');

        $this->assertNotEmpty($result['articles']);
        $this->assertSame('Rekomendasi Laptop untuk Mahasiswa', $result['articles'][0]->title);
        $this->assertStringContainsString('Title: Rekomendasi Laptop untuk Mahasiswa', $result['context']);
    }

    public function test_inactive_product_is_not_returned(): void
    {
        Product::create([
            'name' => 'HP Pavilion 14',
            'slug' => 'hp-pavilion-14',
            'description' => 'Laptop nonaktif untuk pengujian.',
            'price' => 9500000,
            'stock' => 0,
            'category' => 'Laptop',
            'is_active' => false,
        ]);

        $result = app(KnowledgeSearchService::class)->search('HP Pavilion');

        $this->assertCount(0, $result['products']);
    }

    public function test_unpublished_article_is_not_returned(): void
    {
        Article::create([
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'content' => 'Konten draft yang belum dipublikasikan.',
            'is_published' => false,
        ]);

        $result = app(KnowledgeSearchService::class)->search('Draft Rahasia');

        $this->assertCount(0, $result['articles']);
    }
}
