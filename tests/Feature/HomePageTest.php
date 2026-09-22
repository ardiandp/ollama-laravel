<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_products_articles_and_chat_widget(): void
    {
        Product::create([
            'name' => 'ASUS Vivobook 15',
            'slug' => 'asus-vivobook-15',
            'description' => 'Laptop untuk pekerjaan kantor.',
            'price' => 8500000,
            'stock' => 10,
            'category' => 'Laptop',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Produk Non-Aktif',
            'slug' => 'produk-non-aktif',
            'description' => 'Tidak boleh tampil.',
            'price' => 1000,
            'stock' => 1,
            'is_active' => false,
        ]);

        Article::create([
            'title' => 'Rekomendasi Laptop untuk Mahasiswa',
            'slug' => 'rekomendasi-laptop-untuk-mahasiswa',
            'content' => 'Artikel tentang pemilihan laptop untuk mahasiswa.',
            'is_published' => true,
        ]);

        Article::create([
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'content' => 'Tidak boleh tampil.',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Toko ABC')
            ->assertSee('ASUS Vivobook 15')
            ->assertSee('Rp8.500.000')
            ->assertDontSee('Produk Non-Aktif')
            ->assertSee('Rekomendasi Laptop untuk Mahasiswa')
            ->assertDontSee('Artikel Draft')
            ->assertSee('Ada yang bisa kami bantu?');
    }

    public function test_products_page_lists_active_products(): void
    {
        Product::create([
            'name' => 'Mouse Gaming',
            'slug' => 'mouse-gaming',
            'description' => 'Mouse responsif.',
            'price' => 250000,
            'stock' => 20,
            'category' => 'Aksesoris',
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Produk Sembunyi',
            'slug' => 'produk-sembunyi',
            'description' => 'Tidak aktif.',
            'price' => 1000,
            'stock' => 1,
            'is_active' => false,
        ]);

        $response = $this->get('/produk');

        $response->assertOk()
            ->assertSee('Semua Produk')
            ->assertSee('Mouse Gaming')
            ->assertDontSee('Produk Sembunyi');
    }

    public function test_articles_page_lists_published_articles(): void
    {
        Article::create([
            'title' => 'Tips Memilih Laptop',
            'slug' => 'tips-memilih-laptop',
            'content' => 'Panduan lengkap memilih laptop.',
            'is_published' => true,
        ]);

        Article::create([
            'title' => 'Artikel Sembunyi',
            'slug' => 'artikel-sembunyi',
            'content' => 'Draft.',
            'is_published' => false,
        ]);

        $response = $this->get('/artikel');

        $response->assertOk()
            ->assertSee('Semua Artikel')
            ->assertSee('Tips Memilih Laptop')
            ->assertDontSee('Artikel Sembunyi');
    }

    public function test_home_page_shows_empty_state_without_data(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Belum ada produk')
            ->assertSee('Belum ada artikel');
    }
}
