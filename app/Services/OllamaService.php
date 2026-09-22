<?php

namespace App\Services;

use App\Exceptions\OllamaUnavailableException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OllamaService
{
    protected string $url;

    protected string $model;

    protected int $timeout;

    public function __construct()
    {
        $this->url = (string) config('services.ollama.url', 'http://127.0.0.1:11434');
        $this->model = (string) config('services.ollama.model', 'qwen2.5:1.5b');
        $this->timeout = (int) config('services.ollama.timeout', 120);
    }

    /**
     * Send a chat request to Ollama and return the assistant text.
     *
     * @throws OllamaUnavailableException
     */
    public function chat(string $systemPrompt, string $userMessage): string
    {
        try {
            $response = Http::timeout($this->timeout)
                ->retry(3, 500, throw: false)
                ->post($this->endpoint('/api/chat'), [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userMessage],
                    ],
                    'stream' => false,
                ]);
        } catch (\Throwable $exception) {
            Log::error('Ollama connection failure: '.$exception->getMessage());
            throw new OllamaUnavailableException('AI service tidak dapat digunakan.');
        }

        if ($response === null || $response->failed()) {
            Log::error('Ollama HTTP failure: '.($response === null ? 'no response' : $response->status()));
            throw new OllamaUnavailableException('AI service tidak dapat digunakan.');
        }

        $content = $response->json('message.content');

        if (! is_string($content) || trim($content) === '') {
            Log::error('Empty Ollama response received.');
            throw new OllamaUnavailableException('AI service tidak dapat digunakan.');
        }

        return $content;
    }

    /**
     * Check whether Ollama is reachable and the configured model exists.
     *
     * @return array{ollama: bool, model: string}
     */
    public function health(): array
    {
        $result = [
            'ollama' => false,
            'model' => $this->model,
        ];

        try {
            $response = Http::timeout(min($this->timeout, 5))->get($this->endpoint('/api/tags'));
        } catch (\Throwable $exception) {
            Log::warning('Ollama health check connection failure: '.$exception->getMessage());

            return $result;
        }

        if ($response === null || $response->failed()) {
            Log::warning('Ollama health check HTTP failure: '.($response === null ? 'no response' : $response->status()));

            return $result;
        }

        $models = collect($response->json('models', []))->pluck('name');

        if (! $models->contains(fn ($name) => $name === $this->model)) {
            Log::warning('Ollama model not found: '.$this->model);

            return $result;
        }

        $result['ollama'] = true;

        return $result;
    }

    protected function endpoint(string $path): string
    {
        return rtrim($this->url, '/').$path;
    }
}
