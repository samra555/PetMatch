<?php

declare(strict_types=1);

namespace App\Shared\Infrastructure\Bus;

use App\Shared\Application\Bus\QueryBusInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;

final class MessengerQueryBus implements QueryBusInterface
{
    public function __construct(private readonly MessageBusInterface $queryBus) {}

    public function ask(object $query): mixed
    {
        $envelope = $this->queryBus->dispatch($query);
        return $envelope->last(HandledStamp::class)?->getResult();
    }
}

