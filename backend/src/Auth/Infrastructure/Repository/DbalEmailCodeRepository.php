<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Repository;

use App\Auth\Domain\Entity\EmailCode;
use App\Auth\Domain\Repository\EmailCodeRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;
use Doctrine\DBAL\Connection;

final class DbalEmailCodeRepository implements EmailCodeRepositoryInterface
{
    public function __construct(private readonly Connection $connection) {}

    public function save(EmailCode $code): void
    {
        $this->connection->insert('auth_email_codes', [
            'id'           => (string) $code->getId(),
            'email'        => $code->getEmail(),
            'code'         => $code->getCode(),
            'purpose'      => $code->getPurpose(),
            'attempts'     => $code->getAttempts(),
            'max_attempts' => $code->getMaxAttempts(),
            'used'         => $code->isUsed() ? 'true' : 'false',
            'expires_at'   => $code->getExpiresAt()->format('Y-m-d H:i:s'),
            'created_at'   => $code->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    public function update(EmailCode $code): void
    {
        $this->connection->update('auth_email_codes', [
            'attempts' => $code->getAttempts(),
            'used'     => $code->isUsed() ? 'true' : 'false',
        ], [
            'id' => (string) $code->getId(),
        ]);
    }

    public function findActiveByEmail(string $email, string $purpose): ?EmailCode
    {
        $row = $this->connection->fetchAssociative(
            'SELECT * FROM auth_email_codes
             WHERE email = :email
               AND purpose = :purpose
               AND used = false
               AND expires_at > NOW()
             ORDER BY created_at DESC
             LIMIT 1',
            ['email' => strtolower(trim($email)), 'purpose' => $purpose]
        );

        return $row ? $this->hydrate($row) : null;
    }

    public function countRecentByEmail(string $email, int $withinMinutes): int
    {
        $result = $this->connection->fetchOne(
            "SELECT COUNT(*) FROM auth_email_codes
             WHERE email = :email
               AND created_at > NOW() - INTERVAL '{$withinMinutes} minutes'",
            [
                'email' => strtolower(trim($email)),
            ]
        );

        return (int) $result;
    }

    public function invalidateActiveByEmail(string $email, string $purpose): void
    {
        $this->connection->executeStatement(
            "UPDATE auth_email_codes
             SET used = true
             WHERE email   = :email
               AND purpose = :purpose
               AND used    = false
               AND expires_at > NOW()",
            ['email' => strtolower(trim($email)), 'purpose' => $purpose]
        );
    }

    private function hydrate(array $row): EmailCode
    {
        return EmailCode::hydrate(
            id:          Uuid::fromString($row['id']),
            email:       $row['email'],
            code:        $row['code'],
            purpose:     $row['purpose'],
            attempts:    (int) $row['attempts'],
            maxAttempts: (int) $row['max_attempts'],
            used:        $row['used'] === true || $row['used'] === 't' || $row['used'] === '1',
            expiresAt:   new DateTimeImmutable($row['expires_at']),
            createdAt:   new DateTimeImmutable($row['created_at']),
        );
    }
}

