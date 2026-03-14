<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Repository;

use App\Auth\Domain\Entity\RefreshToken;
use App\Auth\Domain\Repository\RefreshTokenRepositoryInterface;
use Doctrine\DBAL\Connection;

final class DbalRefreshTokenRepository implements RefreshTokenRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findByToken(string $token): ?RefreshToken
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM refresh_tokens WHERE token = :token',
            ['token' => $token]
        );
        return $row ? $this->hydrate($row) : null;
    }

    public function save(RefreshToken $token): void
    {
        $this->connection->insert('refresh_tokens', [
            'id'         => (string) $token->getId(),
            'user_id'    => (string) $token->getUserId(),
            'token'      => $token->getToken(),
            'expires_at' => $token->getExpiresAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function delete(RefreshToken $token): void
    {
        $this->connection->delete('refresh_tokens', ['id' => (string) $token->getId()]);
    }

    private function hydrate(array $row): RefreshToken
    {
        // hydration via reflection or factory method
        return RefreshToken::create(
            \App\Shared\Domain\ValueObject\Uuid::fromString($row['user_id'])
        );
    }
}

