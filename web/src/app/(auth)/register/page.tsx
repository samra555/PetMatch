'use client'

import { useState } from 'react'
import { useRouter } from 'next/navigation'
import { useAuth } from '@/lib/hooks/useAuth'
import Link from 'next/link'

function getStrength(pw: string) {
  let s = 0
  if (pw.length >= 8)          s++
  if (/[A-Z]/.test(pw))        s++
  if (/[0-9]/.test(pw))        s++
  if (/[^A-Za-z0-9]/.test(pw)) s++
  return s
}

const STRENGTH = [
  { label: 'Очень слабый', color: 'bg-red-500'    },
  { label: 'Слабый',       color: 'bg-orange-400'  },
  { label: 'Средний',      color: 'bg-yellow-400'  },
  { label: 'Хороший',      color: 'bg-lime-500'    },
  { label: 'Отличный',     color: 'bg-green-500'   },
]

export default function RegisterPage() {
  const [name, setName]         = useState('')
  const [email, setEmail]       = useState('')
  const [password, setPassword] = useState('')
  const [showPw, setShowPw]     = useState(false)
  const [error, setError]       = useState<string | null>(null)
  const { register, isLoading } = useAuth()
  const router = useRouter()

  const strength = getStrength(password)

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setError(null)
    try {
      await register(name, email, password)
      router.push('/discover')
    } catch (err: any) {
      setError(err?.response?.data?.message ?? 'Что-то пошло не так. Попробуй снова.')
    }
  }

  const inputClass =
    'w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl bg-gray-50 ' +
    'focus:outline-none focus:ring-2 focus:ring-orange-400 focus:border-transparent ' +
    'focus:bg-white transition text-gray-900 placeholder:text-gray-400'

  return (
    <div className="min-h-screen flex">

      {/* ─── Левая панель — брендинг ─────────────────────── */}
      <div className="hidden lg:flex lg:w-5/12 flex-col items-center justify-center p-12 relative overflow-hidden"
        style={{ background: 'linear-gradient(135deg, #f97316 0%, #ef4444 100%)' }}>

        {/* Декоративные круги */}
        <div className="absolute -top-16 -left-16 w-64 h-64 bg-white/10 rounded-full" />
        <div className="absolute top-1/3 -right-12 w-48 h-48 bg-white/10 rounded-full" />
        <div className="absolute -bottom-10 left-1/4 w-80 h-80 bg-white/10 rounded-full" />

        <div className="relative text-center text-white">
          <div className="text-8xl mb-6 drop-shadow-lg">🐾</div>
          <h1 className="text-4xl font-bold mb-3 tracking-tight">PetMatch</h1>
          <p className="text-white/80 text-lg mb-10">Tinder для питомцев</p>

          <div className="space-y-3 text-left w-72">
            {[
              { icon: '🔥', title: 'Свайпай', sub: 'Питомцы рядом с тобой' },
              { icon: '💞', title: 'Совпадай', sub: 'Мгновенные уведомления о матчах' },
              { icon: '💬', title: 'Общайся', sub: 'Чат с владельцами питомцев' },
            ].map(f => (
              <div key={f.title}
                className="flex items-center gap-4 bg-white/15 backdrop-blur-sm rounded-2xl px-4 py-3">
                <span className="text-3xl">{f.icon}</span>
                <div>
                  <p className="font-semibold text-white">{f.title}</p>
                  <p className="text-white/70 text-xs">{f.sub}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* ─── Правая панель — форма ───────────────────────── */}
      <div className="flex-1 flex items-center justify-center p-6 bg-gray-50">
        <div className="w-full max-w-md">

          {/* Логотип для мобайла */}
          <div className="lg:hidden text-center mb-8">
            <span className="text-5xl">🐾</span>
            <h1 className="text-2xl font-bold mt-2 text-gray-800">PetMatch</h1>
          </div>

          <div className="bg-white rounded-3xl shadow-xl p-8">
            <div className="mb-7">
              <h2 className="text-2xl font-bold text-gray-900">Создать аккаунт</h2>
              <p className="text-gray-500 text-sm mt-1">Бесплатно и быстро 🚀</p>
            </div>

            {/* Ошибка */}
            {error && (
              <div className="mb-5 flex items-start gap-2.5 bg-red-50 border border-red-200
                text-red-600 rounded-xl px-4 py-3 text-sm">
                <span className="mt-0.5 shrink-0">⚠️</span>
                <span>{error}</span>
              </div>
            )}

            <form onSubmit={handleSubmit} className="space-y-5">

              {/* Имя */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1.5">
                  Ваше имя
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-lg">👤</span>
                  <input type="text" placeholder="Иван Иванов"
                    value={name} onChange={e => setName(e.target.value)} required
                    className={inputClass} />
                </div>
              </div>

              {/* Email */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1.5">
                  Email
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-lg">✉️</span>
                  <input type="email" placeholder="ivan@example.com"
                    value={email} onChange={e => setEmail(e.target.value)} required
                    className={inputClass} />
                </div>
              </div>

              {/* Пароль */}
              <div>
                <label className="block text-sm font-medium text-gray-700 mb-1.5">
                  Пароль
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-lg">🔒</span>
                  <input type={showPw ? 'text' : 'password'}
                    placeholder="Минимум 8 символов"
                    value={password} onChange={e => setPassword(e.target.value)} required
                    className={inputClass + ' pr-12'} />
                  <button type="button" onClick={() => setShowPw(s => !s)}
                    className="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400
                      hover:text-gray-600 transition text-lg">
                    {showPw ? '🙈' : '👁️'}
                  </button>
                </div>

                {/* Индикатор силы пароля */}
                {password && (
                  <div className="mt-2.5">
                    <div className="flex gap-1 mb-1">
                      {[0, 1, 2, 3].map(i => (
                        <div key={i}
                          className={`h-1.5 flex-1 rounded-full transition-all duration-300 ${
                            i < strength ? STRENGTH[strength].color : 'bg-gray-200'
                          }`} />
                      ))}
                    </div>
                    <p className={`text-xs font-medium ${
                      strength >= 3 ? 'text-green-600' : 'text-gray-400'
                    }`}>
                      {STRENGTH[strength]?.label}
                    </p>
                  </div>
                )}
              </div>

              {/* Кнопка */}
              <button type="submit" disabled={isLoading}
                className="w-full py-3.5 rounded-xl font-semibold text-white transition
                  disabled:opacity-50 disabled:cursor-not-allowed
                  shadow-lg shadow-orange-200/60"
                style={{ background: isLoading
                  ? '#f97316'
                  : 'linear-gradient(135deg, #f97316 0%, #ef4444 100%)' }}>
                {isLoading ? (
                  <span className="flex items-center justify-center gap-2">
                    <span className="w-4 h-4 border-2 border-white/30 border-t-white
                      rounded-full animate-spin" />
                    Создаём аккаунт...
                  </span>
                ) : 'Создать аккаунт 🐾'}
              </button>
            </form>

            {/* Ссылка на вход */}
            <p className="text-center mt-6 text-sm text-gray-500">
              Уже есть аккаунт?{' '}
              <Link href="/login"
                className="font-semibold text-orange-500 hover:text-orange-600 transition">
                Войти
              </Link>
            </p>
          </div>

          <p className="text-center text-xs text-gray-400 mt-4">
            Регистрируясь, ты соглашаешься с условиями использования
          </p>
        </div>
      </div>
    </div>
  )
}
