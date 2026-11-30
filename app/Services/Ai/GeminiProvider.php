<?php

namespace App\Services\Ai;

use App\Contracts\AiProviderInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiProvider implements AiProviderInterface
{
    public function __construct(
        private readonly ?string $apiKey,
        private readonly string $model = 'gemini-3.5-flash-lite',
    ) {}

    public function isConfigured(): bool
    {
        return filled($this->apiKey);
    }

    public function providerName(): string
    {
        return 'gemini';
    }

    public function generateJson(string $systemPrompt, string$userPrompt): array
    {
        if (! $this->isConfigured()) {
            return [
                'ok' => false,
                'data' => null,
                'raw' => null,
                'error' => 'GEMINI_API_KEY is not configured.',
            ];
        }

        $maxAttempts = 3;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $result =$this->makeRequest($systemPrompt,$userPrompt);

            if ($result['ok']) {
                return $result;
            }

            // Retry only temporary server, rate-limit, or network errors.
            $retryable =$result['retryable'] ?? false;

            if (! $retryable || $attempt ===$maxAttempts) {
                return $result;
            }

            // Exponential backoff with a little random delay.
            $delay = (2 **$attempt) + random_int(0, 2);

            Log::warning('Retrying Gemini request', [
                'model' => $this->model,
                'attempt' => $attempt,
                'next_attempt' => $attempt + 1, 'delay_seconds' =>$delay,
                'status' => $result['status'] ?? null,
            ]);

            sleep($delay);
        }

        return [
            'ok' => false,
            'data' => null,
            'raw' => null,
            'error' => 'Gemini request failed after retries.',
        ];
    }

    private function makeRequest(string $systemPrompt, string$userPrompt): array
    {
        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            urlencode($this->model)
        );

        try {
            $response = Http::timeout(90)
                ->connectTimeout(15)
                ->withHeaders([
                    'x-goog-api-key' => $this->apiKey,
                ])
                ->acceptJson()
                ->post($endpoint, [
                    'system_instruction' => [
                        'parts' => [
                            ['text' => $systemPrompt],
                        ],
                    ],
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $userPrompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                $status =$response->status();

                Log::warning('Gemini API request failed', [
                    'model' => $this->model,
                    'status' => $status,
                    'body' => $response->body(),
                ]);

                return [
                    'ok' => false,
                    'data' => null,
                    'raw' => $response->body(),
                    'error' => 'Gemini API returned HTTP '.$status,
                    'status' => $status,
                    'retryable' => in_array($status, [408, 429, 500, 502, 503, 504], true),
                ];
            }

            $rawText = (string) data_get($response->json(),
                'candidates.0.content.parts.0.text',
                ''
            );

            $decoded = $this->decodeJsonPayload($rawText);

            if (! is_array($decoded)) {
                return [
                    'ok' => false,
                    'data' => null,
                    'raw' => $rawText,
                    'error' => 'Gemini response was not valid JSON.',
                    'status' => $response->status(),
                    'retryable' => false,
                ];
            }

            return [
                'ok' => true,
                'data' => $decoded,
                'raw' => $rawText,
                'error' => null,
                'status' => $response->status(),
                'retryable' => false,
            ];

        } catch (ConnectionException $e) {
            Log::warning('Gemini connection timeout or network error', [
                'model' => $this->model,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'data' => null,
                'raw' => null,
                'error' => 'Gemini connection timed out. Please try again.',
                'status' => null,
                'retryable' => true,
            ];

        } catch (Throwable $e) {
            Log::error('Gemini API exception', [
                'model' => $this->model,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'data' => null,
                'raw' => null,
                'error' => 'Gemini error: '.$e->getMessage(),
                'status' => null,
                'retryable' => false,
            ];
        }
    }

    private function decodeJsonPayload(string $raw): ?array
    {
        $cleaned = trim($raw);

        if (str_starts_with($cleaned, '```')) {
            $cleaned = (string) preg_replace(
                '/^```(?:json)?\s*|\s*```$/i',
                '',
                $cleaned
            );
        }

        $decoded = json_decode(trim($cleaned), true);

        return is_array($decoded) ? $decoded : null;
    }
}