<?php

namespace App\Contracts;

interface AgentProvider
{
    public function ask(
        string $message,
        string $lang,
        ?string $service,
        string $sessionId
    ): ?string;
}
