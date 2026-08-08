<?php

namespace App\Exceptions;

use Exception;

class PlanLimitException extends Exception
{
    public function __construct(
        public readonly string $feature,
        string $message
    ) {
        parent::__construct($message);
    }
}
