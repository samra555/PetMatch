<?php

declare(strict_types=1);

namespace App\Pet\Domain\ValueObject;

enum Species: string
{
    case Dog = 'dog';
    case Cat = 'cat';
    case Bird = 'bird';
    case Rabbit = 'rabbit';
    case Other = 'other';
}

