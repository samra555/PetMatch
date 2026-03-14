<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Middleware;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

final class AuthMiddleware
{
    public function __construct(private readonly TokenStorageInterface $tokenStorage) {}

    public function onKernelRequest(RequestEvent $event): void
    {
        // JWT validation is handled by ApiAuthenticator
        // This middleware can be used for additional auth checks
    }
}

