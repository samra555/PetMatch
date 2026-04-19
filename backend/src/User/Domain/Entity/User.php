<?php

declare(strict_types=1);

namespace App\User\Domain\Entity;

use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\GeoPoint;
use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class User
{
    private function __construct(
        private readonly Uuid $id,
        private Email $email,
        private ?string $passwordHash,
        private string $name,
        private ?string $avatarUrl,
        private ?GeoPoint $location,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {}

    public static function create(Uuid $id, Email $email, ?string $passwordHash, string $name): self
    {
        return new self(
            id:           $id,
            email:        $email,
            passwordHash: $passwordHash,
            name:         $name,
            avatarUrl:    null,
            location:     null,
            createdAt:    new DateTimeImmutable(),
            updatedAt:    new DateTimeImmutable(),
        );
    }

    public function updateProfile(string $name, ?GeoPoint $location): void
    {
        $this->name      = $name;
        $this->location  = $location;
        $this->updatedAt = new DateTimeImmutable();
    }

    public function getId(): Uuid { return $this->id; }
    public function getEmail(): Email { return $this->email; }
    public function getPasswordHash(): ?string { return $this->passwordHash; }
    public function getName(): string { return $this->name; }
    public function getAvatarUrl(): ?string { return $this->avatarUrl; }
    public function getLocation(): ?GeoPoint { return $this->location; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
}

