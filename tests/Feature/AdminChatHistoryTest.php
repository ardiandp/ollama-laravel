<?php

namespace Tests\Feature;

use App\Models\ChatHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminChatHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_chat_sessions(): void
    {
        $user = User::factory()->create();
        ChatHistory::create([
            'session_id' => 'sess-001',
            'user_message' => 'Ada laptop ASUS?',
            'assistant_message' => 'Ya.',
        ]);
        ChatHistory::create([
            'session_id' => 'sess-002',
            'user_message' => 'Berapa harga iPhone?',
            'assistant_message' => 'Maaf, belum tersedia.',
        ]);

        $this->actingAs($user)
            ->get('/admin/chat-histories')
            ->assertOk()
            ->assertSee('sess-001')
            ->assertSee('sess-002');
    }

    public function test_admin_can_view_session_detail(): void
    {
        $user = User::factory()->create();
        ChatHistory::create([
            'session_id' => 'sess-001',
            'user_message' => 'Ada laptop ASUS?',
            'assistant_message' => 'Ya, ASUS Vivobook 15 tersedia.',
            'context' => '=== PRODUCTS ===',
            'model' => 'qwen2.5:1.5b',
            'response_time_ms' => 1500,
        ]);

        $this->actingAs($user)
            ->get('/admin/chat-histories/sess-001')
            ->assertOk()
            ->assertSee('Ada laptop ASUS?')
            ->assertSee('ASUS Vivobook 15 tersedia')
            ->assertSee('qwen2.5:1.5b');
    }

    public function test_missing_session_returns_404(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/chat-histories/tidak-ada')
            ->assertStatus(404);
    }

    public function test_admin_can_delete_chat_session(): void
    {
        $user = User::factory()->create();
        ChatHistory::create([
            'session_id' => 'sess-001',
            'user_message' => 'Halo',
            'assistant_message' => 'Hai',
        ]);

        $this->actingAs($user)
            ->delete('/admin/chat-histories/sess-001')
            ->assertRedirect(route('admin.chat-histories.index'));

        $this->assertDatabaseMissing('chat_histories', ['session_id' => 'sess-001']);
    }
}
