<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ChatHistory;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_model_can_be_created(): void
    {
        $product = Product::create([
            'name' => 'ASUS Vivobook 15',
            'slug' => 'asus-vivobook-15',
            'description' => 'Laptop untuk pekerjaan kantor.',
            'price' => 8500000,
            'stock' => 10,
            'category' => 'Laptop',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'slug' => 'asus-vivobook-15',
        ]);
        $this->assertSame('ASUS Vivobook 15', $product->fresh()->name);
    }

    public function test_article_model_can_be_created(): void
    {
        $article = Article::create([
            'title' => 'Rekomendasi Laptop untuk Mahasiswa',
            'slug' => 'rekomendasi-laptop-untuk-mahasiswa',
            'content' => 'Artikel tentang pemilihan laptop untuk mahasiswa.',
            'is_published' => true,
        ]);

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'slug' => 'rekomendasi-laptop-untuk-mahasiswa',
        ]);
        $this->assertSame('Rekomendasi Laptop untuk Mahasiswa', $article->fresh()->title);
    }

    public function test_chat_history_model_can_be_created(): void
    {
        $history = ChatHistory::create([
            'session_id' => 'session-123',
            'user_message' => 'Halo',
            'assistant_message' => 'Hai',
            'context' => '=== PRODUCTS ===',
            'model' => 'qwen2.5:1.5b',
            'response_time_ms' => 1500,
        ]);

        $this->assertDatabaseHas('chat_histories', [
            'id' => $history->id,
            'session_id' => 'session-123',
        ]);
        $this->assertSame('Hai', $history->fresh()->assistant_message);
    }
}
