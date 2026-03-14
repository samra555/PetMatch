<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\RefreshToken;

use App\Auth\Application\Service\TokenService;
use App\Auth\Domain\Repository\RefreshTokenRepositoryInterface;
use App\Shared\Domain\Exception\ValidationException;

final class RefreshTokenUseCase
{
    public function __construct(
        private readonly RefreshTokenRepositoryInterface $refreshTokenRepository,
        private readonly TokenService $tokenService,
    ) {}

    public function __invoke(RefreshTokenRequest $request): RefreshTokenResponse
    {
        $token = $this->refreshTokenRepository->findByToken($request->refreshToken);

        if ($token === null || $token->isExpired()) {
            throw new ValidationException(['refresh_token' => 'Invalid or expired refresh token']);
        }

        $this->refreshTokenRepository->delete($token);
        $tokens = $this->tokenService->createTokenPair($token->getUserId());

        return new RefreshTokenResponse(
            accessToken:  $tokens['access_token'],
            refreshToken: $tokens['refresh_token'],
            expiresIn:    $tokens['expires_in'],
        );
    }
}

