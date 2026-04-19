<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\VerifyCode;

final class VerifyCodeResponse
{
    public function __construct(
        public readonly string $accessToken,
        public readonly string $refreshToken,
        public readonly int $expiresIn,
        public readonly ?string $userId = null,
    ) {}

    public function toArray(): array
    {
        $data = [
            'access_token'  => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'expires_in'    => $this->expiresIn,
            'token_type'    => 'Bearer',
        ];

        if ($this->userId !== null) {
            $data['user_id'] = $this->userId;
        }

        return $data;
    }
}

