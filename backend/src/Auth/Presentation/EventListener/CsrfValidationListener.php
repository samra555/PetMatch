<?php

declare(strict_types=1);

namespace App\Auth\Presentation\EventListener;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Double-Submit Cookie CSRF-защита.
 *
 * Алгоритм:
 *  1. При логине бэк ставит csrf_token (не httpOnly) рядом с access_token (httpOnly).
 *  2. Фронт читает csrf_token через document.cookie.
 *  3. К каждому мутирующему запросу добавляет заголовок X-CSRF-Token: <значение>.
 *  4. Этот листенер сравнивает заголовок с кукой.
 *
 * Почему это работает: злоумышленник с другого origin не может прочитать куку,
 * поэтому не может подставить правильный заголовок.
 */
final class CsrfValidationListener implements EventSubscriberInterface
{
    /** HTTP-методы, которые не меняют состояние — CSRF не нужен */
    private const SAFE_METHODS = ['GET', 'HEAD', 'OPTIONS'];

    /** Auth-эндпоинты освобождены: пользователь ещё не аутентифицирован, куки нет */
    private const EXCLUDED_PREFIXES = [
        '/api/v1/auth/',
    ];

    public static function getSubscribedEvents(): array
    {
        // Приоритет 7: после роутера (32) и файервола Symfony (8), до контроллера
        return [KernelEvents::REQUEST => ['onKernelRequest', 7]];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        // Безопасные методы не требуют CSRF
        if (in_array($request->getMethod(), self::SAFE_METHODS, true)) {
            return;
        }

        // Auth-эндпоинты — пользователь ещё не залогинен, куки нет
        foreach (self::EXCLUDED_PREFIXES as $prefix) {
            if (str_starts_with($request->getPathInfo(), $prefix)) {
                return;
            }
        }

        // Если access_token-куки нет — пользователь не аутентифицирован через куки.
        // Запрос может идти с Bearer-заголовком (мобилка) — там CSRF не нужен.
        if (!$request->cookies->has('access_token')) {
            return;
        }

        $csrfHeader = $request->headers->get('X-CSRF-Token', '');
        $csrfCookie = $request->cookies->get('csrf_token', '');

        if ($csrfHeader === '' || $csrfCookie === '' || !hash_equals($csrfCookie, $csrfHeader)) {
            $event->setResponse(new JsonResponse(
                ['success' => false, 'message' => 'Invalid or missing CSRF token'],
                403
            ));
        }
    }
}

