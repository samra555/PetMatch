<?php

declare(strict_types=1);

namespace App\Auth\Presentation\Http;

use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Хелпер для работы с httpOnly-куками токенов.
 *
 * access_token  — httpOnly, путь /                   (живёт 1 час)
 * refresh_token — httpOnly, путь /api/v1/auth/refresh (живёт 30 дней)
 * csrf_token    — НЕ httpOnly (JS читает его для Double-Submit CSRF паттерна)
 */
final class CookieTokenHelper
{
    private const REFRESH_TTL_DAYS = 30;

    public static function attachAuthCookies(Response $response, array $tokens, bool $secure = false): void
    {
        $expiresIn = $tokens['expires_in'] ?? 3600;

        // access_token — httpOnly, весь сайт
        $response->headers->setCookie(
            Cookie::create('access_token')
                ->withValue($tokens['access_token'])
                ->withExpires(time() + $expiresIn)
                ->withPath('/')
                ->withSecure($secure)
                ->withHttpOnly(true)
                ->withSameSite('lax')
        );

        // refresh_token — httpOnly, только путь /api/v1/auth/refresh
        $response->headers->setCookie(
            Cookie::create('refresh_token')
                ->withValue($tokens['refresh_token'])
                ->withExpires(time() + self::REFRESH_TTL_DAYS * 24 * 3600)
                ->withPath('/api/v1/auth/refresh')
                ->withSecure($secure)
                ->withHttpOnly(true)
                ->withSameSite('lax')
        );

        // csrf_token — НЕ httpOnly, JS обязан его прочитать и отправить заголовком X-CSRF-Token
        $response->headers->setCookie(
            Cookie::create('csrf_token')
                ->withValue(bin2hex(random_bytes(16)))
                ->withExpires(time() + $expiresIn)
                ->withPath('/')
                ->withSecure($secure)
                ->withHttpOnly(false)
                ->withSameSite('strict')
        );
    }

    public static function clearAuthCookies(Response $response): void
    {
        $response->headers->clearCookie('access_token', '/');
        $response->headers->clearCookie('refresh_token', '/api/v1/auth/refresh');
        $response->headers->clearCookie('csrf_token', '/');
    }
}

