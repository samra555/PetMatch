<?php

declare(strict_types=1);

namespace App\Pet\Domain\ValueObject;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';
}

