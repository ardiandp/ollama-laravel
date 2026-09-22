<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatUiTest extends TestCase
{
    public function test_chat_page_loads(): void
    {
        $response = $this->get('/chat');

        $response->assertOk()
            ->assertSee('ABC AI Assistant')
            ->assertSee('Powered by Laravel + Ollama + Qwen');
    }
}
