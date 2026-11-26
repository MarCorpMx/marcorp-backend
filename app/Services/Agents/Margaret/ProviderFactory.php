<?php

namespace App\Services\Agents\Margaret;

use App\Contracts\AgentProvider;

class ProviderFactory
{
    public function make(): AgentProvider
    {
        return match (config('services.margaret.driver')) {
            'fallback' => new FailingProvider(),
            'gemini' => new GeminiProvider(),
            default => new MockProvider(),
        };
    }
}
