<?php

namespace Tests\Feature;

use App\Exceptions\OllamaUnavailableException;
use App\Services\OllamaService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OllamaServiceTest extends TestCase
{
    public function test_ollama_service_can_be_faked_with_http_fake(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/api/chat' => Http::response([
                'message' => ['content' => 'Halo dari Qwen.'],
            ], 200),
        ]);

        $answer = app(OllamaService::class)->chat('System prompt', 'Halo');

        $this->assertSame('Halo dari Qwen.', $answer);

        Http::assertSent(function ($request) {
            return $request->url() === 'http://127.0.0.1:11434/api/chat'
                && $request['stream'] === false
                && $request['model'] === 'qwen2.5:1.5b'
                && $request['messages'][0]['role'] === 'system'
                && $request['messages'][1]['role'] === 'user';
        });
    }

    public function test_empty_content_is_treated_as_ai_failure(): void
    {
        Http::fake([
            'http://127.0.0.1:11434/api/chat' => Http::response([
                'message' => ['content' => '   '],
            ], 200),
        ]);

        $this->expectException(OllamaUnavailableException::class);

        app(OllamaService::class)->chat('System prompt', 'Halo');
    }
}
