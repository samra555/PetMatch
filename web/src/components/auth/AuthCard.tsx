'use client'

import { CSSProperties, useEffect, useState } from 'react'
import { useRouter } from 'next/navigation'
import { useAuth } from '@/lib/hooks/useAuth'

// ─── Password strength ───────────────────────────────────────────────────────
function getStrength(pw: string): number {
  let s = 0
  if (pw.length >= 8)          s++
  if (/[A-Z]/.test(pw))        s++
  if (/[0-9]/.test(pw))        s++
  if (/[^A-Za-z0-9]/.test(pw)) s++
  return s
}

const STRENGTH = [
  { label: 'Очень слабый', color: '#ef4444' },
  { label: 'Слабый',       color: '#f97316' },
  { label: 'Средний',      color: '#eab308' },
  { label: 'Хороший',      color: '#84cc16' },
  { label: 'Отличный',     color: '#22c55e' },
]

// ─── Декоративные животные ───────────────────────────────────────────────────
// Все животные прижаты к левому или правому краю, чтобы не перекрывались формой
interface AnimalDef {
  emoji: string
  pos:   CSSProperties
  dur:   string
  del:   string
  size:  string
}

const ANIMALS: AnimalDef[] = [
  // Левая колонка
  { emoji: '🐶', pos: { top: '6%',     left: '3%'  }, dur: '3.2s', del: '0s',   size: '3.4rem' },
  { emoji: '🐰', pos: { top: '22%',    left: '2%'  }, dur: '3.8s', del: '1.0s', size: '3rem'   },
  { emoji: '🦋', pos: { top: '40%',    left: '4%'  }, dur: '4.0s', del: '0.5s', size: '2.8rem' },
  { emoji: '🐻', pos: { top: '58%',    left: '2%'  }, dur: '3.5s', del: '0.8s', size: '3.2rem' },
  { emoji: '🐹', pos: { bottom: '10%', left: '5%'  }, dur: '3.7s', del: '1.6s', size: '2.6rem' },
  { emoji: '🐸', pos: { bottom: '26%', left: '9%'  }, dur: '3.9s', del: '0.2s', size: '2.6rem' },
  // Правая колонка
  { emoji: '🐱', pos: { top: '6%',     right: '3%' }, dur: '4.1s', del: '0.6s', size: '3.2rem' },
  { emoji: '🦊', pos: { top: '22%',    right: '2%' }, dur: '4.5s', del: '0.3s', size: '3.4rem' },
  { emoji: '🐠', pos: { top: '40%',    right: '4%' }, dur: '4.8s', del: '0.9s', size: '2.8rem' },
  { emoji: '🐼', pos: { top: '58%',    right: '2%' }, dur: '4.2s', del: '1.3s', size: '3.2rem' },
  { emoji: '🦜', pos: { bottom: '10%', right: '5%' }, dur: '5.0s', del: '0.4s', size: '2.8rem' },
  { emoji: '🐧', pos: { bottom: '26%', right: '9%' }, dur: '4.4s', del: '1.8s', size: '2.6rem' },
]


interface Props {
  defaultTab?: 'login' | 'register'
}

export default function AuthCard({ defaultTab = 'login' }: Props) {
  // Блокируем прокрутку страницы, чтобы колесо мыши не зумило/скроллило верстку
  useEffect(() => {
    const prevHtmlOverflow = document.documentElement.style.overflow
    const prevBodyOverflow = document.body.style.overflow
    const prevBodyHeight   = document.body.style.height
    document.documentElement.style.overflow = 'hidden'
    document.body.style.overflow = 'hidden'
    document.body.style.height   = '100%'

    const preventScroll = (e: Event) => { e.preventDefault() }
    window.addEventListener('wheel', preventScroll, { passive: false })
    window.addEventListener('touchmove', preventScroll, { passive: false })

    return () => {
      document.documentElement.style.overflow = prevHtmlOverflow
      document.body.style.overflow = prevBodyOverflow
      document.body.style.height   = prevBodyHeight
      window.removeEventListener('wheel', preventScroll)
      window.removeEventListener('touchmove', preventScroll)
    }
  }, [])

  const [tab, setTab]     = useState<'login' | 'register'>(defaultTab)
  const [error, setError] = useState<string | null>(null)

  const [loginEmail,    setLoginEmail]    = useState('')
  const [loginPassword, setLoginPassword] = useState('')
  const [showLoginPw,   setShowLoginPw]   = useState(false)

  const [name,      setName]      = useState('')
  const [regEmail,  setRegEmail]  = useState('')
  const [regPw,     setRegPw]     = useState('')
  const [showRegPw, setShowRegPw] = useState(false)

  const { login, register, isLoading } = useAuth()
  const router  = useRouter()
  const strength = getStrength(regPw)

  const switchTab = (t: 'login' | 'register') => { setTab(t); setError(null) }

  const handleLogin = async (e: React.FormEvent) => {
    e.preventDefault(); setError(null)
    try { await login(loginEmail, loginPassword); router.push('/discover') }
    catch (err: any) { setError(err?.response?.data?.message ?? 'Неверный email или пароль') }
  }

  const handleRegister = async (e: React.FormEvent) => {
    e.preventDefault(); setError(null)
    try { await register(name, regEmail, regPw); router.push('/discover') }
    catch (err: any) { setError(err?.response?.data?.message ?? 'Что-то пошло не так. Попробуй снова.') }
  }

  const inputCls =
    'w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 ' +
    'focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 ' +
    'focus:border-transparent transition text-gray-900 placeholder:text-gray-400 text-sm'

  const Spinner = () => (
    <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin inline-block" />
  )

  return (
    /* ── Фиксированный фон на весь экран, не реагирует на прокрутку ── */
    <div
      className="fixed inset-0 overflow-hidden w-screen h-screen"
      style={{
        backgroundImage: 'url(/images/login-page.png)',
        backgroundSize: 'cover',
        backgroundPosition: 'center center',
        backgroundRepeat: 'no-repeat',
        backgroundAttachment: 'fixed',
        backgroundColor: '#a9bfd8',
      }}
    >
      {/* ── Лёгкий оверлей поверх фото ── */}
      <div className="absolute inset-0 bg-black/15 pointer-events-none" />

      {/* ── Животные (абсолютные, только md+) ── */}
      {ANIMALS.map((a, i) => (
        <div key={i} className="absolute select-none pointer-events-none hidden md:block"
          style={{
            ...a.pos,
            fontSize: a.size,
            lineHeight: 1,
            animation: `petFloat ${a.dur} ease-in-out infinite ${a.del}`,
            filter: 'drop-shadow(0 4px 12px rgba(0,0,0,0.5))',
          }}>
          {a.emoji}
        </div>
      ))}

      {/* ── Центрирующая обёртка — статичная, без скролла ── */}
      <div className="absolute inset-0 flex items-center justify-center px-4">

      {/* ── КАРТОЧКА (скролл только внутри карточки на маленьких экранах) ── */}
      <div
        className="relative z-10 w-full max-w-[420px] rounded-3xl overflow-y-auto flex flex-col bg-white/95 backdrop-blur-md mx-auto border border-gray-200 shadow-2xl"
        style={{
          maxHeight: 'calc(100vh - 32px)',
          boxShadow: '0 32px 80px rgba(0,0,0,0.55), 0 0 70px rgba(59,130,246,0.18)',
          outline: '1px solid rgba(0,0,0,0.06)',
        }}
      >
        {/* ── Синяя шапка с лого ── */}
        <div
          className="flex flex-col items-center justify-center pt-8 pb-7 px-8 relative overflow-hidden"
          style={{ background: 'linear-gradient(160deg, #1e40af 0%, #1d4ed8 50%, #2563eb 100%)' }}
        >
          {/* декоративные кружки внутри шапки */}
          <div className="absolute -top-8 -right-8 w-28 h-28 rounded-full bg-white/10 pointer-events-none" />
          <div className="absolute -bottom-6 -left-6 w-20 h-20 rounded-full bg-white/10 pointer-events-none" />

          <span className="text-5xl mb-2 drop-shadow-lg relative z-10">🐾</span>
          <h1 className="text-2xl font-bold text-white relative z-10 tracking-tight">PetMatch</h1>
          <p className="text-blue-200 text-xs mt-1 relative z-10">Тиндер для питомцев</p>
        </div>

        {/* ── Табы ── */}
        <div className="flex bg-white">
          {(['login', 'register'] as const).map(t => (
            <button
              key={t}
              type="button"
              onClick={() => switchTab(t)}
              className={`flex-1 py-3.5 text-sm font-semibold transition-all relative ${
                tab === t
                  ? 'text-blue-600 bg-white'
                  : 'text-gray-400 bg-gray-50 hover:text-gray-600 hover:bg-gray-100/60'
              }`}
            >
              {t === 'login' ? '🔑 Войти' : '✨ Регистрация'}
              {tab === t && (
                <span className="absolute bottom-0 left-6 right-6 h-0.5 rounded-t-full bg-blue-500" />
              )}
            </button>
          ))}
        </div>

        {/* ── Тело формы ── */}
        <div className="bg-white px-8 pb-8 pt-6 flex-1">

          {/* Ошибка */}
          {error && (
            <div className="mb-5 flex items-start gap-2 bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm">
              <span className="shrink-0 mt-0.5">⚠️</span>
              <span>{error}</span>
            </div>
          )}

          {/* ── Форма входа ── */}
          {tab === 'login' && (
            <form onSubmit={handleLogin} className="space-y-4">
              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">
                  Email
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                  <input type="email" placeholder="you@example.com" required
                    value={loginEmail} onChange={e => setLoginEmail(e.target.value)}
                    className={inputCls} />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">
                  Пароль
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">🔒</span>
                  <input type={showLoginPw ? 'text' : 'password'} placeholder="••••••••" required
                    value={loginPassword} onChange={e => setLoginPassword(e.target.value)}
                    className={inputCls + ' pr-12'} />
                  <button type="button" onClick={() => setShowLoginPw(v => !v)}
                    className="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition text-base">
                    {showLoginPw ? '🙈' : '👁️'}
                  </button>
                </div>
              </div>

              <button type="submit" disabled={isLoading}
                className="w-full py-3.5 rounded-xl font-semibold text-white transition-all disabled:opacity-50 mt-1"
                style={{
                  background: 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                  boxShadow: '0 4px 18px rgba(59,130,246,0.45)',
                }}>
                {isLoading
                  ? <span className="flex items-center justify-center gap-2"><Spinner /> Входим...</span>
                  : 'Войти 🐾'}
              </button>

              <p className="text-center text-sm text-gray-500 pt-1">
                Нет аккаунта?{' '}
                <button type="button" onClick={() => switchTab('register')}
                  className="font-semibold text-blue-500 hover:text-blue-700 transition">
                  Зарегистрироваться
                </button>
              </p>
            </form>
          )}

          {/* ── Форма регистрации ── */}
          {tab === 'register' && (
            <form onSubmit={handleRegister} className="space-y-4">
              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">
                  Ваше имя
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">👤</span>
                  <input type="text" placeholder="Иван Иванов" required
                    value={name} onChange={e => setName(e.target.value)}
                    className={inputCls} />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">
                  Email
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                  <input type="email" placeholder="you@example.com" required
                    value={regEmail} onChange={e => setRegEmail(e.target.value)}
                    className={inputCls} />
                </div>
              </div>

              <div>
                <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">
                  Пароль
                </label>
                <div className="relative">
                  <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">🔒</span>
                  <input type={showRegPw ? 'text' : 'password'} placeholder="Минимум 8 символов" required
                    value={regPw} onChange={e => setRegPw(e.target.value)}
                    className={inputCls + ' pr-12'} />
                  <button type="button" onClick={() => setShowRegPw(v => !v)}
                    className="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition text-base">
                    {showRegPw ? '🙈' : '👁️'}
                  </button>
                </div>

                {regPw && (
                  <div className="mt-2.5">
                    <div className="flex gap-1 mb-1.5">
                      {[0, 1, 2, 3].map(i => (
                        <div key={i} className="h-1.5 flex-1 rounded-full transition-all duration-300"
                          style={{ background: i < strength ? STRENGTH[strength].color : '#e5e7eb' }} />
                      ))}
                    </div>
                    <p className="text-xs font-semibold" style={{ color: STRENGTH[strength]?.color }}>
                      {STRENGTH[strength]?.label}
                    </p>
                  </div>
                )}
              </div>

              <button type="submit" disabled={isLoading}
                className="w-full py-3.5 rounded-xl font-semibold text-white transition-all disabled:opacity-50 mt-1"
                style={{
                  background: 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
                  boxShadow: '0 4px 18px rgba(59,130,246,0.45)',
                }}>
                {isLoading
                  ? <span className="flex items-center justify-center gap-2"><Spinner /> Создаём аккаунт...</span>
                  : 'Создать аккаунт 🐾'}
              </button>

              <p className="text-center text-sm text-gray-500 pt-1">
                Уже есть аккаунт?{' '}
                <button type="button" onClick={() => switchTab('login')}
                  className="font-semibold text-blue-500 hover:text-blue-700 transition">
                  Войти
                </button>
              </p>
            </form>
          )}
        </div>

        {/* ── Подвал карточки ── */}
        <div className="bg-white px-8 pb-5 text-center">
          <p className="text-xs text-gray-400">© 2025 PetMatch · Все права защищены</p>
        </div>
      </div>
      </div>{/* конец центрирующей обёртки */}
    </div>
  )
}
