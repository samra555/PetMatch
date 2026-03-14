<?php

declare(strict_types=1);

namespace App\Search\Infrastructure\Repository;

use App\Search\Domain\Repository\SearchRepositoryInterface;
use App\Search\Domain\ValueObject\SearchCriteria;
use App\Shared\Application\DTO\PaginatedResult;
use Elastic\Elasticsearch\Client;

final class ElasticsearchSearchRepository implements SearchRepositoryInterface
{
    public function __construct(private readonly Client $client) {}

    public function search(SearchCriteria $criteria): PaginatedResult
    {
        $must = [];
        if ($criteria->species) $must[] = ['term' => ['species' => $criteria->species]];
        if ($criteria->gender)  $must[] = ['term' => ['gender'  => $criteria->gender]];

        $params = [
            'index' => 'pets',
            'body'  => [
                'query' => ['bool' => ['must' => $must ?: [['match_all' => (object)[]]] ]],
                'from'  => ($criteria->page - 1) * $criteria->perPage,
                'size'  => $criteria->perPage,
            ],
        ];

        $response = $this->client->search($params)->asArray();
        $total    = $response['hits']['total']['value'];
        $items    = array_map(fn($hit) => $hit['_source'], $response['hits']['hits']);

        return new PaginatedResult($items, $total, $criteria->page, $criteria->perPage);
    }

    public function searchNearby(float $lat, float $lon, int $radiusKm, SearchCriteria $criteria): PaginatedResult
    {
        // TODO: implement geo_distance query
        return $this->search($criteria);
    }
}

