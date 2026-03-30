<?php

declare(strict_types=1);

namespace App\Auth\Application\Service;

use App\Auth\Domain\Entity\RefreshToken;
use App\Auth\Domain\Repository\RefreshTokenRepositoryInterface;
use App\Auth\Infrastructure\Security\JwtTokenManager;
use App\Shared\Domain\ValueObject\Uuid;

final class TokenService implements TokenServiceInterface
{
    public function __construct(
        private readonly JwtTokenManager $jwtManager,
        private readonly RefreshTokenRepositoryInterface $refreshTokenRepository,
    ) {}

    public function createTokenPair(Uuid $userId): array
    {
        $accessToken  = $this->jwtManager->create((string) $userId);
        $refreshToken = RefreshToken::create($userId);

        $this->refreshTokenRepository->save($refreshToken);

        return [
            'access_token'  => $accessToken,
            'refresh_token' => $refreshToken->getToken(),
            'expires_in'    => 3600,
        ];
    }
}

