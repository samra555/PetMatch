import axios from 'axios'
import { getCsrfToken } from '@/lib/csrf'

const BASE_URL = process.env.NEXT_PUBLIC_API_URL ?? 'http://localhost/api/v1'

const api = axios.create({
  baseURL: BASE_URL,
  headers: { 'Content-Type': 'application/json' },
  // Браузер автоматически отправляет httpOnly-куки (access_token) с каждым запросом
  withCredentials: true,
})

// ── CSRF: добавляем X-CSRF-Token ко всем мутирующим запросам ──────────────────
api.interceptors.request.use(config => {
  const method = (config.method ?? '').toUpperCase()
  if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {
    const csrf = getCsrfToken()
    if (csrf) config.headers['X-CSRF-Token'] = csrf
  }
  return config
})

// ── 401 → пробуем обновить токены → повторяем запрос → иначе /login ──────────
let isRefreshing = false
let failedQueue: Array<{ resolve: () => void; reject: (e: unknown) => void }> = []

function processQueue(error: unknown): void {
  failedQueue.forEach(p => (error ? p.reject(error) : p.resolve()))
  failedQueue = []
}

api.interceptors.response.use(
  res => res,
  async (err) => {
    const original = err.config

    // Если 401 и запрос ещё не был повторён
    if (err.response?.status === 401 && !original._retry) {
      // Несколько параллельных запросов упало с 401 — ставим их в очередь
      if (isRefreshing) {
        return new Promise<void>((resolve, reject) => {
          failedQueue.push({ resolve, reject })
        })
          .then(() => api(original))
          .catch(e => Promise.reject(e))
      }

      original._retry = true
      isRefreshing = true

      try {
        // refresh_token лежит в httpOnly-куке с Path=/api/v1/auth/refresh
        // Браузер отправит её автоматически на этот URL
        await axios.post(`${BASE_URL}/auth/refresh`, {}, { withCredentials: true })

        processQueue(null)
        return api(original)
      } catch (refreshError) {
        processQueue(refreshError)
        if (typeof window !== 'undefined') {
          window.location.href = '/login'
        }
        return Promise.reject(refreshError)
      } finally {
        isRefreshing = false
      }
    }

    return Promise.reject(err)
  },
)

export default api

