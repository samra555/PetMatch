<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

class AccessDeniedException extends DomainException
{
    public function __construct(string $message = 'Access denied')
    {
        parent::__construct($message, 403);
    }
}

