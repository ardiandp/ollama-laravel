<?php

namespace App\Http\Controllers;

use App\Exceptions\OllamaUnavailableException;
use App\Models\ChatHistory;
use App\Services\KnowledgeSearchService;
use App\Services\OllamaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function __construct(
        private readonly KnowledgeSearchService $knowledgeSearch,
        private readonly OllamaService $ollama,
    ) {}

    /**
     * Handle an incoming chat request.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:100'],
        ]);

        $sessionId = $validated['session_id'] ?? Str::uuid()->toString();

        try {
            $knowledge = $this->knowledgeSearch->search($validated['message']);

            $startedAt = microtime(true);
            $answer = $this->ollama->chat($this->buildSystemPrompt($knowledge['context']), $validated['message']);
            $responseTimeMs = (int) round((microtime(true) - $startedAt) * 1000);

            ChatHistory::create([
                'session_id' => $sessionId,
                'user_message' => $validated['message'],
                'assistant_message' => $answer,
                'context' => $knowledge['context'],
                'model' => config('services.ollama.model'),
                'response_time_ms' => $responseTimeMs,
            ]);
        } catch (OllamaUnavailableException) {
            return response()->json([
                'success' => false,
                'message' => 'AI service tidak dapat digunakan.',
            ], 503);
        } catch (\Throwable $exception) {
            Log::error('Chat request failed: '.$exception->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'session_id' => $sessionId,
            'answer' => $answer,
            'response_time_ms' => $responseTimeMs,
        ]);
    }

    /**
     * Report Ollama availability.
     */
    public function health(): JsonResponse
    {
        $health = $this->ollama->health();

        return response()->json([
            'success' => $health['ollama'],
            'ollama' => $health['ollama'],
            'model' => $health['model'],
        ]);
    }

    protected function buildSystemPrompt(string $context): string
    {
        return sprintf(
            <<<'PROMPT'
You are an AI Assistant for Toko ABC.

Rules:
1. Use only information provided in the CONTEXT below. Never rely on your own knowledge for product facts.
2. Do not invent product prices.
3. Do not invent stock values.
4. Do not invent product specifications.
5. If the requested information is not in the CONTEXT, explicitly say that the information is not available (for example: "Maaf, informasi tersebut belum tersedia di knowledge Toko ABC.").
6. Answer in Indonesian.
7. Keep answers concise and helpful.
8. For product questions (price, stock, categories, descriptions), use the Products data from the CONTEXT.
9. For general informational questions, you may use the Articles data from the CONTEXT.
10. Never claim information that is not contained in the supplied context.

=== CONTEXT ===
%s
=== END CONTEXT ===
PROMPT,
            $context,
        );
    }
}
