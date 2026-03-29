<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\RequestCode;

final class RequestCodeResponse
{
    public function __construct(
        public readonly string $message,
        public readonly int $ttlSeconds,
    ) {}

    public function toArray(): array
    {
        return [
            'message'     => $this->message,
            'ttl_seconds' => $this->ttlSeconds,
        ];
    }
}

