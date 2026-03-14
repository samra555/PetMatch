<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Database\Hydrator;

use ReflectionClass;

final class ReflectionHydrator implements HydratorInterface
{
    public function hydrate(array $data, string $class): object
    {
        $reflection = new ReflectionClass($class);
        $instance = $reflection->newInstanceWithoutConstructor();

        foreach ($data as $key => $value) {
            $property = $reflection->getProperty($this->toCamelCase($key));
            $property->setAccessible(true);
            $property->setValue($instance, $value);
        }

        return $instance;
    }

    private function toCamelCase(string $snake): string
    {
        return lcfirst(str_replace('_', '', ucwords($snake, '_')));
    }
}

