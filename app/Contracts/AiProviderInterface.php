<?php

namespace App\Contracts;

interface AiProviderInterface
{
    public function isConfigured(): bool;

    public function providerName(): string;

    /**
     * Generate a structured JSON response from the LLM.
     *
     * @return array{ok: bool, data: ?array<string, mixed>, raw: ?string, error: ?string}
     */
    public function generateJson(string $systemPrompt, string $userPrompt): array;
}