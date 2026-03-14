<?php

declare(strict_types=1);

namespace App\Pet\Domain\Entity;

use App\Shared\Domain\ValueObject\Uuid;
use DateTimeImmutable;

final class PetPhoto
{
    public function __construct(
        private readonly Uuid $id,
        private readonly Uuid $petId,
        private readonly string $url,
        private readonly int $sortOrder,
        private readonly DateTimeImmutable $createdAt,
    ) {}

    public static function create(Uuid $petId, string $url, int $sortOrder = 0): self
    {
        return new self(Uuid::generate(), $petId, $url, $sortOrder, new DateTimeImmutable());
    }

    public function getId(): Uuid { return $this->id; }
    public function getPetId(): Uuid { return $this->petId; }
    public function getUrl(): string { return $this->url; }
    public function getSortOrder(): int { return $this->sortOrder; }
}

