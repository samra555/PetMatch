<?php

declare(strict_types=1);

namespace App\Shared\Presentation\Middleware;

use App\Shared\Domain\Exception\AccessDeniedException;
use App\Shared\Domain\Exception\DomainException;
use App\Shared\Domain\Exception\NotFoundException;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Presentation\ApiResponse;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::EXCEPTION, priority: 100)]
final class ExceptionListenerMiddleware
{
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        $response = match (true) {
            $exception instanceof ValidationException   => ApiResponse::error($exception->getMessage(), 422, $exception->getErrors()),
            $exception instanceof NotFoundException     => ApiResponse::error($exception->getMessage(), 404),
            $exception instanceof AccessDeniedException => ApiResponse::error($exception->getMessage(), 403),
            $exception instanceof DomainException       => ApiResponse::error($exception->getMessage(), 400),
            $exception instanceof \InvalidArgumentException => ApiResponse::error($exception->getMessage(), 422),
            default => null,
        };

        if ($response !== null) {
            $event->setResponse($response);
        }
    }
}

