/**
 * Читает CSRF-токен из куки csrf_token.
 *
 * Кука выставляется бэкендом при логине и НЕ является httpOnly,
 * поэтому JS может её прочитать. Отправляется заголовком X-CSRF-Token
 * на каждый мутирующий запрос (Double-Submit Cookie паттерн).
 */
export function getCsrfToken(): string {
  if (typeof document === 'undefined') return ''
  const match = document.cookie.match(/(?:^|;\s*)csrf_token=([^;]*)/)
  return match ? decodeURIComponent(match[1]) : ''
}

