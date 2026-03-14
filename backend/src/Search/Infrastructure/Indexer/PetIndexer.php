<?php

declare(strict_types=1);

namespace App\Search\Infrastructure\Indexer;

use Elastic\Elasticsearch\Client;

final class PetIndexer
{
    public function __construct(private readonly Client $client) {}

    public function index(array $petData): void
    {
        $this->client->index([
            'index' => 'pets',
            'id'    => $petData['id'],
            'body'  => $petData,
        ]);
    }

    public function delete(string $petId): void
    {
        $this->client->delete(['index' => 'pets', 'id' => $petId]);
    }
}

