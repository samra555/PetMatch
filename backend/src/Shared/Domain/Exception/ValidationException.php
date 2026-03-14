<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

class ValidationException extends DomainException
{
    public function __construct(private readonly array $errors)
    {
        parent::__construct('Validation failed', 422);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}

