<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_articles(): void
    {
        $user = User::factory()->create();
        Article::create([
            'title' => 'Artikel Baru',
            'slug' => 'artikel-baru',
            'content' => 'Isi artikel.',
        ]);

        $this->actingAs($user)
            ->get('/admin/articles')
            ->assertOk()
            ->assertSee('Artikel Baru');
    }

    public function test_admin_can_create_article(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/articles', [
                'title' => 'Artikel Baru',
                'content' => 'Isi artikel yang panjang.',
                'is_published' => 1,
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'title' => 'Artikel Baru',
            'slug' => 'artikel-baru',
            'is_published' => true,
        ]);
    }

    public function test_article_store_validates_title_and_content(): void
    {
        $user = User::factory()->create();

        $this->from('/admin/articles/create')->actingAs($user)
            ->post('/admin/articles', [
                'title' => '',
                'content' => '',
            ])
            ->assertRedirect('/admin/articles/create')
            ->assertSessionHasErrors(['title', 'content']);
    }

    public function test_admin_can_update_article(): void
    {
        $user = User::factory()->create();
        $article = Article::create([
            'title' => 'Artikel Lama',
            'slug' => 'artikel-lama',
            'content' => 'Konten lama.',
        ]);

        $this->actingAs($user)
            ->put("/admin/articles/{$article->id}", [
                'title' => 'Artikel Revisi',
                'content' => 'Konten baru.',
                'is_published' => 0,
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Artikel Revisi',
            'slug' => 'artikel-revisi',
            'is_published' => false,
        ]);
    }

    public function test_admin_can_delete_article(): void
    {
        $user = User::factory()->create();
        $article = Article::create([
            'title' => 'Artikel Baru',
            'slug' => 'artikel-baru',
            'content' => 'Isi artikel.',
        ]);

        $this->actingAs($user)
            ->delete("/admin/articles/{$article->id}")
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }
}
