<?php

namespace App\Services\Ai;

use App\Contracts\AiProviderInterface;

class AiManager
{
    public function provider(): AiProviderInterface
    {
        $selected = strtolower((string) config('services.ai.provider', 'gemini'));

        return match ($selected) {
            'openai' => new OpenAiProvider(
                config('services.ai.openai.api_key'),
                (string) config('services.ai.openai.model', 'gpt-4o-mini')
            ),
            default => new GeminiProvider(
                config('services.ai.gemini.api_key'),
                (string) config('services.ai.gemini.model', 'gemini-2.5-flash')
            ),
        };
    }

    public function isLiveAiAvailable(): bool
    {
        return $this->provider()->isConfigured();
    }
}