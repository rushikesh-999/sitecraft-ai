<?php

namespace App\Services\Ai;

use App\Contracts\AiProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class OpenAiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $model = 'gpt-4o-mini',
    ) {
    }

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    public function providerName(): string
    {
        return 'openai';
    }

    public function generateJson(string $systemPrompt, string $userPrompt): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'data' => null,
                'raw' => null,
                'error' => 'OPENAI_API_KEY is not configured.',
            ];
        }

        try {
            $response = Http::withToken((string) $this->apiKey)
                ->timeout(45)
                ->acceptJson()
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'temperature' => 0.2,
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                ]);

            if (! $response->successful()) {
                return [
                    'ok' => false,
                    'data' => null,
                    'raw' => $response->body(),
                    'error' => 'OpenAI API returned HTTP '.$response->status(),
                ];
            }

            $rawText = (string) data_get($response->json(), 'choices.0.message.content', '');
            $decoded = json_decode(trim($rawText), true);

            if (! is_array($decoded)) {
                return [
                    'ok' => false,
                    'data' => null,
                    'raw' => $rawText,
                    'error' => 'OpenAI response was not valid JSON.',
                ];
            }

            return [
                'ok' => true,
                'data' => $decoded,
                'raw' => $rawText,
                'error' => null,
            ];
        } catch (Throwable $e) {
            Log::warning('OpenAI API exception', ['error' => $e->getMessage()]);

            return [
                'ok' => false,
                'data' => null,
                'raw' => null,
                'error' => $e->getMessage(),
            ];
        }
    }
}