<?php

declare(strict_types=1);

namespace App\User\Infrastructure\Repository;

use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Repository\UserRepositoryInterface;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\ParameterType;

final class DbalUserRepository implements UserRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function findById(Uuid $id): ?User
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM users WHERE id = :id',
            ['id' => (string) $id]
        );
        return $row ? $this->hydrate($row) : null;
    }

    public function findByEmail(Email $email): ?User
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM users WHERE email = :email',
            ['email' => (string) $email]
        );
        return $row ? $this->hydrate($row) : null;
    }
    public function save(User $user): void

    {
        $this->connection->insert(
            'users',
            [
                'id'            => (string) $user->getId(),
                'email'         => (string) $user->getEmail(),
                'password_hash' => $user->getPasswordHash(),
                'name'          => $user->getName(),
                'created_at'    => $user->getCreatedAt()->format('Y-m-d H:i:s'),
            ],
            [
                // Явный тип для null: без него DBAL может послать '' вместо NULL
                'password_hash' => $user->getPasswordHash() === null
                    ? ParameterType::NULL
                    : ParameterType::STRING,
            ]
        );
    }

    public function update(User $user): void
    {
        $this->connection->update('users', [
            'name'       => $user->getName(),
            'avatar_url' => $user->getAvatarUrl(),
            'updated_at' => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
        ], ['id' => (string) $user->getId()]);
    }

    private function hydrate(array $row): User
    {
        return User::create(
            id:           Uuid::fromString($row['id']),
            email:        Email::fromString($row['email']),
            passwordHash: $row['password_hash'],
            name:         $row['name'],
        );
    }
}

