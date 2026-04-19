import { NextResponse } from 'next/server'
import type { NextRequest } from 'next/server'

/**
 * Next.js Middleware — серверная защита роутов.
 *
 * Запускается на Edge Runtime ДО рендера страницы, поэтому:
 * - нет мигания (flash) незащищённого контента
 * - httpOnly-куки доступны (middleware работает на сервере, не в браузере)
 *
 * Логика:
 *  • нет access_token → редирект на /login
 *  • есть access_token → пропускаем (истёкший токен обработает axios 401-interceptor)
 */
export function middleware(request: NextRequest) {

  // Проверяем наличие access_token (httpOnly — JS не может, middleware — может)
  const token = request.cookies.get('access_token')?.value

  if (!token) {
    const loginUrl = new URL('/login', request.url)
    return NextResponse.redirect(loginUrl)
  }

  return NextResponse.next()
}

export const config = {
  // Защищаем все страницы кроме:
  // - /login, /register (страницы аутентификации)
  // - /_next/* (статика Next.js)
  // - /images/* (фоновые изображения)
  // - /favicon.ico
  matcher: [
    '/((?!login|register|_next/static|_next/image|images|favicon\\.ico).*)',
  ],
}

