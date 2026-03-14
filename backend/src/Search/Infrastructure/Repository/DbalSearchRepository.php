<?php

declare(strict_types=1);

namespace App\Search\Infrastructure\Repository;

use App\Search\Domain\Repository\SearchRepositoryInterface;
use App\Search\Domain\ValueObject\SearchCriteria;
use App\Shared\Application\DTO\PaginatedResult;
use Doctrine\DBAL\Connection;

final class DbalSearchRepository implements SearchRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function search(SearchCriteria $criteria): PaginatedResult
    {
        $qb = $this->connection->createQueryBuilder()
            ->select('p.*')->from('pets', 'p');

        if ($criteria->species) {
            $qb->andWhere('p.species = :species')->setParameter('species', $criteria->species);
        }
        if ($criteria->breed) {
            $qb->andWhere('p.breed ILIKE :breed')->setParameter('breed', '%'.$criteria->breed.'%');
        }
        if ($criteria->gender) {
            $qb->andWhere('p.gender = :gender')->setParameter('gender', $criteria->gender);
        }

        $total = (int) (clone $qb)->select('COUNT(*)')->fetchOne();
        $offset = ($criteria->page - 1) * $criteria->perPage;
        $rows = $qb->setFirstResult($offset)->setMaxResults($criteria->perPage)->fetchAllAssociative();

        return new PaginatedResult($rows, $total, $criteria->page, $criteria->perPage);
    }

    public function searchNearby(float $lat, float $lon, int $radiusKm, SearchCriteria $criteria): PaginatedResult
    {
        // TODO: implement PostGIS geo query
        return $this->search($criteria);
    }
}

