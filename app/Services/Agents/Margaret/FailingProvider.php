<?php

namespace App\Services\Agents\Margaret;

use App\Contracts\AgentProvider;
use RuntimeException;

class FailingProvider implements AgentProvider
{
    public function ask(
        string $message,
        string $lang,
        ?string $service,
        string $sessionId
    ): ?string {
        throw new RuntimeException('Forced provider failure');
    }
}
