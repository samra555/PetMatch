<?php

declare(strict_types=1);

namespace App\Shared\Domain\Exception;

class NotFoundException extends DomainException
{
    public function __construct(string $resource, string $id)
    {
        parent::__construct("$resource with id '$id' not found", 404);
    }
}

