<?php

declare(strict_types=1);

namespace App\Pet\Infrastructure\Storage;

final class S3PhotoStorage
{
    public function __construct(
        private readonly string $bucket,
        private readonly string $region,
    ) {}

    public function upload(string $localPath, string $key): string
    {
        // TODO: integrate AWS SDK S3 client
        return "https://{$this->bucket}.s3.{$this->region}.amazonaws.com/{$key}";
    }

    public function delete(string $key): void
    {
        // TODO: integrate AWS SDK S3 client
    }
}

