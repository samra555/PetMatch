<?php

declare(strict_types=1);

namespace App\Auth\Infrastructure\Security;

use App\User\Domain\Repository\UserRepositoryInterface;
use App\Shared\Domain\ValueObject\Uuid;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\Authenticator\AbstractAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport;

final class ApiAuthenticator extends AbstractAuthenticator
{
    public function __construct(
        private readonly JwtTokenManager $jwtManager,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function supports(Request $request): ?bool
    {
        // Поддерживаем оба варианта: Bearer-заголовок (мобилка/старые клиенты) и httpOnly-кука (веб)
        return $request->headers->has('Authorization')
            || $request->cookies->has('access_token');
    }

    public function authenticate(Request $request): Passport
    {
        // Приоритет: заголовок Authorization → затем кука access_token
        $authHeader = $request->headers->get('Authorization', '');
        $token = $authHeader !== ''
            ? str_replace('Bearer ', '', $authHeader)
            : $request->cookies->get('access_token', '');

        try {
            $payload = $this->jwtManager->decode($token);
        } catch (\Throwable) {
            throw new AuthenticationException('Invalid token');
        }

        return new SelfValidatingPassport(
            new UserBadge($payload['sub'], function (string $id) {
                $user = $this->userRepository->findById(Uuid::fromString($id));
                if ($user === null) {
                    throw new \Symfony\Component\Security\Core\Exception\UserNotFoundException();
                }
                return new SecurityUser($user);
            })
        );
    }

    public function onAuthenticationSuccess(Request $request, TokenInterface $token, string $firewallName): ?Response
    {
        return null;
    }

    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
    {
        return new Response('{"error":"Unauthorized"}', 401, ['Content-Type' => 'application/json']);
    }
}

