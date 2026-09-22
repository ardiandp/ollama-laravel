<?php

namespace Tests\Feature;

use App\Models\ChatHistory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_chat_api_rejects_missing_message(): void
    {
        $response = $this->postJson('/api/chat');

        $response->assertStatus(422);
    }

    public function test_chat_api_rejects_short_message(): void
    {
        $response = $this->postJson('/api/chat', ['message' => 'a']);

        $response->assertStatus(422);
    }

    public function test_successful_chat_stores_chat_history(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/api/chat' => Http::response([
                'message' => ['content' => 'Ya, ASUS Vivobook 15 tersedia dengan harga Rp8.500.000.'],
            ], 200),
        ]);

        $response = $this->postJson('/api/chat', [
            'message' => 'Apakah ada laptop ASUS di bawah 10 juta?',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['success', 'session_id', 'answer', 'response_time_ms']);

        $this->assertNotEmpty($response->json('session_id'));

        $this->assertDatabaseHas('chat_histories', [
            'session_id' => $response->json('session_id'),
            'model' => 'qwen2.5:1.5b',
        ]);

        $this->assertSame(
            $response->json('session_id'),
            ChatHistory::query()
                ->where('session_id', $response->json('session_id'))
                ->value('session_id'),
        );
    }

    public function test_ollama_failure_returns_http_503(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/api/chat' => Http::response('internal error', 500),
        ]);

        $response = $this->postJson('/api/chat', [
            'message' => 'Apakah ada laptop ASUS?',
        ]);

        $response->assertStatus(503)
            ->assertExactJson([
                'success' => false,
                'message' => 'AI service tidak dapat digunakan.',
            ]);
    }

    public function test_existing_session_id_is_preserved(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/api/chat' => Http::response([
                'message' => ['content' => 'Halo.'],
            ], 200),
        ]);

        $response = $this->postJson('/api/chat', [
            'message' => 'Halo apakabar?',
            'session_id' => 'my-session-123',
        ]);

        $response->assertOk()->assertJsonPath('session_id', 'my-session-123');
    }
}
