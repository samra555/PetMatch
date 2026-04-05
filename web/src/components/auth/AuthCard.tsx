'use client'

import { CSSProperties, useCallback, useEffect, useRef, useState } from 'react'
import Image from 'next/image'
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

// ─── Извлечь читаемую ошибку из ответа бэка ────────────────────────────────
// Бэк возвращает: { success: false, message: "Validation failed", errors: { email: "..." } }
// Показываем первое значение из errors, иначе message, иначе fallback
function extractError(err: unknown, fallback: string): string {
  const data = (err as any)?.response?.data
  if (!data) return fallback
  if (data.errors && typeof data.errors === 'object') {
    const first = Object.values(data.errors)[0]
    if (first) return String(first)
  }
  if (data.message && data.message !== 'Validation failed') return data.message
  return fallback
}


type Tab     = 'login' | 'register'
type Method  = 'password' | 'code'
type CodeStep = 'email' | 'verify'

interface Props {
  defaultTab?: Tab
}

export default function AuthCard({ defaultTab = 'login' }: Props) {
  // ── Блокируем прокрутку ──
  useEffect(() => {
    const prev = {
      html: document.documentElement.style.overflow,
      body: document.body.style.overflow,
      h:    document.body.style.height,
    }
    document.documentElement.style.overflow = 'hidden'
    document.body.style.overflow = 'hidden'
    document.body.style.height   = '100%'
    const block = (e: Event) => e.preventDefault()
    window.addEventListener('wheel', block, { passive: false })
    window.addEventListener('touchmove', block, { passive: false })
    return () => {
      document.documentElement.style.overflow = prev.html
      document.body.style.overflow = prev.body
      document.body.style.height   = prev.h
      window.removeEventListener('wheel', block)
      window.removeEventListener('touchmove', block)
    }
  }, [])

  // ── Общее состояние ──
  const [tab, setTab]       = useState<Tab>(defaultTab)
  const [method, setMethod] = useState<Method>('password')
  const [error, setError]   = useState<string | null>(null)
  const [success, setSuccess] = useState<string | null>(null)

  // ── Login: password ──
  const [loginEmail, setLoginEmail]       = useState('')
  const [loginPassword, setLoginPassword] = useState('')
  const [showLoginPw, setShowLoginPw]     = useState(false)

  // ── Register: password ──
  const [name, setName]             = useState('')
  const [regEmail, setRegEmail]     = useState('')
  const [regPw, setRegPw]           = useState('')
  const [showRegPw, setShowRegPw]   = useState(false)
  const [regPwStep, setRegPwStep]   = useState<'form' | 'verify'>('form')
  const [regPwDigits, setRegPwDigits] = useState(['', '', '', '', '', ''])
  const regPwCodeRefs = useRef<(HTMLInputElement | null)[]>([])

  // ── Code-based auth ──
  const [codeEmail, setCodeEmail]     = useState('')
  const [codeName, setCodeName]       = useState('')
  const [codeStep, setCodeStep]       = useState<CodeStep>('email')
  const [codeDigits, setCodeDigits]   = useState(['', '', '', '', '', ''])
  const [countdown, setCountdown]     = useState(0)
  const codeInputRefs = useRef<(HTMLInputElement | null)[]>([])

  const { login, register, requestCode, verifyCode, isLoading } = useAuth()
  const router   = useRouter()
  const strength = getStrength(regPw)

  // ── Таймер повторной отправки ──
  useEffect(() => {
    if (countdown <= 0) return
    const id = setTimeout(() => setCountdown(c => c - 1), 1000)
    return () => clearTimeout(id)
  }, [countdown])

  // ── Переключатели ──
  const switchTab = (t: Tab) => {
    setTab(t); setMethod('password'); setError(null); setSuccess(null)
    setCodeStep('email'); setCodeDigits(['', '', '', '', '', ''])
    setRegPwStep('form'); setRegPwDigits(['', '', '', '', '', ''])
  }
  const switchMethod = (m: Method) => {
    setMethod(m); setError(null); setSuccess(null)
    setCodeStep('email'); setCodeDigits(['', '', '', '', '', ''])
    setRegPwStep('form'); setRegPwDigits(['', '', '', '', '', ''])
  }

  // ── Обработчики: пароль ──
  const handleLoginPw = async (e: React.FormEvent) => {
    e.preventDefault(); setError(null)
    try { await login(loginEmail, loginPassword); router.push('/discover') }
    catch (err: any) { setError(extractError(err, 'Неверный email или пароль')) }
  }

  // Шаг 1: отправить OTP на email
  const handleRegisterPw = async (e: React.FormEvent) => {
    e.preventDefault(); setError(null); setSuccess(null)
    try {
      await requestCode(regEmail, 'register')
      setRegPwStep('verify')
      setCountdown(60)
      setTimeout(() => regPwCodeRefs.current[0]?.focus(), 100)
    } catch (err: any) {
      setError(extractError(err, 'Не удалось отправить код'))
    }
  }

  // Шаг 2: подтвердить OTP и создать аккаунт с паролем
  const handleRegisterPwVerify = useCallback(async (digits: string[]) => {
    const code = digits.join('')
    if (code.length !== 6) return
    setError(null)
    try {
      await register(name, regEmail, regPw, code)
      router.push('/discover')
    } catch (err: any) {
      setError(extractError(err, 'Что-то пошло не так'))
      setRegPwDigits(['', '', '', '', '', ''])
      setTimeout(() => regPwCodeRefs.current[0]?.focus(), 100)
    }
  }, [name, regEmail, regPw, register, router])

  // ── Обработчики: код ──
  const handleRequestCode = async (e: React.FormEvent) => {
    e.preventDefault(); setError(null); setSuccess(null)
    const purpose = tab // 'login' | 'register'
    if (purpose === 'register' && !codeName.trim()) {
      setError('Введите имя'); return
    }
    try {
      const res = await requestCode(codeEmail, purpose)
      setSuccess(res?.message ?? 'Код отправлен!')
      setCodeStep('verify')
      setCountdown(60)
      // Фокус на первый инпут кода
      setTimeout(() => codeInputRefs.current[0]?.focus(), 100)
    } catch (err: any) {
      setError(extractError(err, 'Не удалось отправить код'))
    }
  }

  const handleVerifyCode = useCallback(async (digits: string[]) => {
    const code = digits.join('')
    if (code.length !== 6) return
    setError(null); setSuccess(null)
    const purpose = tab
    try {
      await verifyCode(codeEmail, code, purpose, purpose === 'register' ? codeName : undefined)
      router.push('/discover')
    } catch (err: any) {
      setError(extractError(err, 'Неверный код'))
      setCodeDigits(['', '', '', '', '', ''])
      setTimeout(() => codeInputRefs.current[0]?.focus(), 100)
    }
  }, [tab, codeEmail, codeName, verifyCode, router])

  const handleResend = async () => {
    if (countdown > 0) return
    setError(null); setSuccess(null)
    try {
      await requestCode(codeEmail, tab)
      setSuccess('Код отправлен повторно!')
      setCountdown(60)
      setCodeDigits(['', '', '', '', '', ''])
      setTimeout(() => codeInputRefs.current[0]?.focus(), 100)
    } catch (err: any) {
      setError(extractError(err, 'Не удалось переотправить код'))
    }
  }

  // ── Обработка ввода 6-значного кода ──
  const handleCodeDigitChange = (index: number, value: string) => {
    if (!/^\d?$/.test(value)) return
    const next = [...codeDigits]
    next[index] = value
    setCodeDigits(next)
    if (value && index < 5) {
      codeInputRefs.current[index + 1]?.focus()
    }
    // Авто-подтверждение когда введены все 6
    if (value && next.every(d => d !== '')) {
      handleVerifyCode(next)
    }
  }

  const handleCodeKeyDown = (index: number, e: React.KeyboardEvent) => {
    if (e.key === 'Backspace' && !codeDigits[index] && index > 0) {
      codeInputRefs.current[index - 1]?.focus()
    }
  }

  const handleCodePaste = (e: React.ClipboardEvent) => {
    e.preventDefault()
    const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6)
    if (!pasted) return
    const next = [...codeDigits]
    for (let i = 0; i < 6; i++) next[i] = pasted[i] || ''
    setCodeDigits(next)
    if (next.every(d => d !== '')) {
      handleVerifyCode(next)
    } else {
      codeInputRefs.current[pasted.length]?.focus()
    }
  }

  // ── Стили ──
  const inputCls =
    'w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-gray-50 ' +
    'focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-400 ' +
    'focus:border-transparent transition text-gray-900 placeholder:text-gray-400 text-sm'

  const btnPrimary =
    'w-full py-3.5 rounded-xl font-semibold text-white transition-all disabled:opacity-50'

  const btnStyle = {
    background: 'linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%)',
    boxShadow: '0 4px 18px rgba(59,130,246,0.45)',
  }

  const Spinner = () => (
    <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin inline-block" />
  )

  // ── Метод-переключатель (табы Пароль / Код) ──
  const MethodToggle = () => (
    <div className="flex gap-2 mb-5">
      {([
        { key: 'password' as Method, icon: '🔒', label: 'Пароль' },
        { key: 'code' as Method,     icon: '✉️', label: 'Код на email' },
      ]).map(m => (
        <button
          key={m.key}
          type="button"
          onClick={() => switchMethod(m.key)}
          className={`flex-1 py-2.5 rounded-xl text-sm font-medium transition-all border ${
            method === m.key
              ? 'bg-blue-50 border-blue-200 text-blue-700 shadow-sm'
              : 'bg-gray-50 border-gray-200 text-gray-500 hover:bg-gray-100'
          }`}
        >
          {m.icon} {m.label}
        </button>
      ))}
    </div>
  )

  // ── 6-значный код-инпут ──
  const CodeInput = () => (
    <div className="flex justify-center gap-2 mb-4" onPaste={handleCodePaste}>
      {codeDigits.map((d, i) => (
        <input
          key={i}
          ref={el => { codeInputRefs.current[i] = el }}
          type="text"
          inputMode="numeric"
          maxLength={1}
          value={d}
          onChange={e => handleCodeDigitChange(i, e.target.value)}
          onKeyDown={e => handleCodeKeyDown(i, e)}
          className="w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-200 transition text-gray-900"
          autoComplete="one-time-code"
        />
      ))}
    </div>
  )

  return (
    /* ── Фиксированный фон на весь экран ── */
    <div
      className="fixed inset-0 overflow-hidden w-screen h-screen"
      style={{ background: 'linear-gradient(135deg, #3884da 0%, #73bdfa 40%, #6abdfe 60%, #3884da 100%)' }}
    >
      {/* ── Центральное изображение целиком ── */}
      <div className="absolute inset-0">
        <Image src="/images/login-page.png" alt="" fill priority quality={90} className="object-contain" />
      </div>

      {/* ── Лёгкий оверлей ── */}
      <div className="absolute inset-0 bg-black/10 pointer-events-none" style={{ zIndex: 2 }} />

      {/* ── Животные (абсолютные, только md+) ── */}
      {ANIMALS.map((a, i) => (
        <div key={i} className="absolute select-none pointer-events-none hidden md:block"
          style={{
            ...a.pos,
            fontSize: a.size,
            lineHeight: 1,
            animation: `petFloat ${a.dur} ease-in-out infinite ${a.del}`,
            filter: 'drop-shadow(0 4px 12px rgba(0,0,0,0.5))',
            zIndex: 3,
          }}>
          {a.emoji}
        </div>
      ))}

      {/* ── Центрирующая обёртка — статичная, без скролла ── */}
      <div className="absolute inset-0 flex items-center justify-center px-4" style={{ zIndex: 4 }}>

      {/* ── КАРТОЧКА (скролл только внутри карточки на маленьких экранах) ── */}
      <div
        className="relative z-10 w-full max-w-[420px] rounded-3xl overflow-y-auto flex flex-col bg-white/95 backdrop-blur-md mx-auto border border-gray-200 shadow-2xl"
        style={{
          maxHeight: 'calc(100vh - 32px)',
          boxShadow: '0 32px 80px rgba(0,0,0,0.55), 0 0 70px rgba(59,130,246,0.18)',
          outline: '1px solid rgba(0,0,0,0.06)',
        }}
      >
        {/* ── Шапка ── */}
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

        {/* ── Табы Войти / Регистрация ── */}
        <div className="flex bg-white">
          {(['login', 'register'] as const).map(t => (
            <button key={t} type="button" onClick={() => switchTab(t)}
              className={`flex-1 py-3.5 text-sm font-semibold transition-all relative ${
                tab === t ? 'text-blue-600 bg-white' : 'text-gray-400 bg-gray-50 hover:text-gray-600 hover:bg-gray-100/60'
              }`}>
              {t === 'login' ? '🔑 Войти' : '✨ Регистрация'}
              {tab === t && <span className="absolute bottom-0 left-6 right-6 h-0.5 rounded-t-full bg-blue-500" />}
            </button>
          ))}
        </div>

        {/* ── Тело формы ── */}
        <div className="bg-white px-8 pb-8 pt-6 flex-1">

          {/* Ошибка */}
          {error && (
            <div className="mb-4 flex items-start gap-2 bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm">
              <span className="shrink-0 mt-0.5">⚠️</span>
              <span>{error}</span>
            </div>
          )}

          {/* Успех */}
          {success && (
            <div className="mb-4 flex items-start gap-2 bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm">
              <span className="shrink-0 mt-0.5">✅</span>
              <span>{success}</span>
            </div>
          )}

          {/* ╔══ ВХОД ══╗ */}
          {tab === 'login' && (
            <>
              <MethodToggle />

              {/* Вход по паролю */}
              {method === 'password' && (
                <form onSubmit={handleLoginPw} className="space-y-4">
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Email</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                      <input type="email" placeholder="you@example.com" required
                        value={loginEmail} onChange={e => setLoginEmail(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Пароль</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">🔒</span>
                      <input type={showLoginPw ? 'text' : 'password'} placeholder="••••••••" required
                        value={loginPassword} onChange={e => setLoginPassword(e.target.value)} className={inputCls + ' pr-12'} />
                      <button type="button" onClick={() => setShowLoginPw(v => !v)}
                        className="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition text-base">
                        {showLoginPw ? '🙈' : '👁️'}
                      </button>
                    </div>
                  </div>
                  <button type="submit" disabled={isLoading} className={btnPrimary + ' mt-1'} style={btnStyle}>
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Входим...</span>
                      : 'Войти 🐾'}
                  </button>
                </form>
              )}

              {/* Вход по коду */}
              {method === 'code' && codeStep === 'email' && (
                <form onSubmit={handleRequestCode} className="space-y-4">
                  <p className="text-sm text-gray-500 text-center mb-2">
                    Мы отправим 6-значный код на вашу почту
                  </p>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Email</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                      <input type="email" placeholder="you@example.com" required
                        value={codeEmail} onChange={e => setCodeEmail(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <button type="submit" disabled={isLoading} className={btnPrimary + ' mt-1'} style={btnStyle}>
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Отправляем...</span>
                      : 'Получить код 📩'}
                  </button>
                </form>
              )}

              {method === 'code' && codeStep === 'verify' && (
                <div className="space-y-4">
                  <p className="text-sm text-gray-500 text-center">
                    Код отправлен на <span className="font-semibold text-gray-700">{codeEmail}</span>
                  </p>
                  <CodeInput />
                  <button
                    onClick={() => handleVerifyCode(codeDigits)}
                    disabled={isLoading || codeDigits.some(d => !d)}
                    className={btnPrimary} style={btnStyle}
                  >
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Проверяем...</span>
                      : 'Подтвердить 🐾'}
                  </button>
                  <div className="text-center">
                    {countdown > 0 ? (
                      <p className="text-sm text-gray-400">Отправить повторно через {countdown}с</p>
                    ) : (
                      <button type="button" onClick={handleResend} disabled={isLoading}
                        className="text-sm font-semibold text-blue-500 hover:text-blue-700 transition">
                        Отправить код повторно
                      </button>
                    )}
                  </div>
                  <button type="button" onClick={() => { setCodeStep('email'); setCodeDigits(['','','','','','']); setError(null); setSuccess(null) }}
                    className="w-full text-sm text-gray-400 hover:text-gray-600 transition">
                    ← Изменить email
                  </button>
                </div>
              )}

              <p className="text-center text-sm text-gray-500 pt-4">
                Нет аккаунта?{' '}
                <button type="button" onClick={() => switchTab('register')}
                  className="font-semibold text-blue-500 hover:text-blue-700 transition">
                  Зарегистрироваться
                </button>
              </p>
            </>
          )}

          {/* ╔══ РЕГИСТРАЦИЯ ══╗ */}
          {tab === 'register' && (
            <>
              <MethodToggle />

              {/* Регистрация по паролю — Шаг 1: форма */}
              {method === 'password' && regPwStep === 'form' && (
                <form onSubmit={handleRegisterPw} className="space-y-4">
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Ваше имя</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">👤</span>
                      <input type="text" placeholder="Иван Иванов" required
                        value={name} onChange={e => setName(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Email</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                      <input type="email" placeholder="you@example.com" required
                        value={regEmail} onChange={e => setRegEmail(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Пароль</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">🔒</span>
                      <input type={showRegPw ? 'text' : 'password'} placeholder="Минимум 8 символов" required
                        value={regPw} onChange={e => setRegPw(e.target.value)} className={inputCls + ' pr-12'} />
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
                  <button type="submit" disabled={isLoading} className={btnPrimary + ' mt-1'} style={btnStyle}>
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Отправляем код...</span>
                      : 'Далее — подтвердить email 📩'}
                  </button>
                </form>
              )}

              {/* Регистрация по паролю — Шаг 2: ввод OTP */}
              {method === 'password' && regPwStep === 'verify' && (
                <div className="space-y-4">
                  <p className="text-sm text-gray-500 text-center">
                    Код отправлен на <span className="font-semibold text-gray-700">{regEmail}</span>
                  </p>
                  <div className="flex justify-center gap-2">
                    {regPwDigits.map((d, i) => (
                      <input
                        key={i}
                        ref={el => { regPwCodeRefs.current[i] = el }}
                        type="text"
                        inputMode="numeric"
                        maxLength={1}
                        value={d}
                        onChange={e => {
                          const val = e.target.value.replace(/\D/, '')
                          const next = [...regPwDigits]
                          next[i] = val
                          setRegPwDigits(next)
                          if (val && i < 5) regPwCodeRefs.current[i + 1]?.focus()
                          if (val && next.every(x => x !== '')) handleRegisterPwVerify(next)
                        }}
                        onKeyDown={e => {
                          if (e.key === 'Backspace' && !regPwDigits[i] && i > 0)
                            regPwCodeRefs.current[i - 1]?.focus()
                        }}
                        onPaste={e => {
                          e.preventDefault()
                          const pasted = e.clipboardData.getData('text').replace(/\D/g, '').slice(0, 6)
                          const next = [...regPwDigits]
                          for (let j = 0; j < 6; j++) next[j] = pasted[j] || ''
                          setRegPwDigits(next)
                          if (next.every(x => x !== '')) handleRegisterPwVerify(next)
                          else regPwCodeRefs.current[pasted.length]?.focus()
                        }}
                        className="w-12 h-14 text-center text-xl font-bold rounded-xl border-2 border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-200 transition text-gray-900"
                        autoComplete="one-time-code"
                      />
                    ))}
                  </div>
                  <button
                    onClick={() => handleRegisterPwVerify(regPwDigits)}
                    disabled={isLoading || regPwDigits.some(d => !d)}
                    className={btnPrimary} style={btnStyle}
                  >
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Создаём аккаунт...</span>
                      : 'Подтвердить и создать аккаунт 🐾'}
                  </button>
                  <div className="text-center">
                    {countdown > 0 ? (
                      <p className="text-sm text-gray-400">Отправить повторно через {countdown}с</p>
                    ) : (
                      <button type="button" disabled={isLoading}
                        onClick={async () => { await requestCode(regEmail, 'register'); setCountdown(60); setRegPwDigits(['','','','','','']) }}
                        className="text-sm font-semibold text-blue-500 hover:text-blue-700 transition">
                        Отправить код повторно
                      </button>
                    )}
                  </div>
                  <button type="button"
                    onClick={() => { setRegPwStep('form'); setRegPwDigits(['','','','','','']); setError(null) }}
                    className="w-full text-sm text-gray-400 hover:text-gray-600 transition">
                    ← Изменить данные
                  </button>
                </div>
              )}


              {/* Регистрация по коду */}
              {method === 'code' && codeStep === 'email' && (
                <form onSubmit={handleRequestCode} className="space-y-4">
                  <p className="text-sm text-gray-500 text-center mb-2">
                    Без пароля — мы отправим код на почту
                  </p>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Ваше имя</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">👤</span>
                      <input type="text" placeholder="Иван Иванов" required
                        value={codeName} onChange={e => setCodeName(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <div>
                    <label className="block text-xs font-semibold text-gray-500 mb-1.5 uppercase tracking-wider">Email</label>
                    <div className="relative">
                      <span className="absolute left-3.5 top-1/2 -translate-y-1/2 text-base pointer-events-none">✉️</span>
                      <input type="email" placeholder="you@example.com" required
                        value={codeEmail} onChange={e => setCodeEmail(e.target.value)} className={inputCls} />
                    </div>
                  </div>
                  <button type="submit" disabled={isLoading} className={btnPrimary + ' mt-1'} style={btnStyle}>
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Отправляем...</span>
                      : 'Получить код 📩'}
                  </button>
                </form>
              )}

              {method === 'code' && codeStep === 'verify' && (
                <div className="space-y-4">
                  <p className="text-sm text-gray-500 text-center">
                    Код отправлен на <span className="font-semibold text-gray-700">{codeEmail}</span>
                  </p>
                  <CodeInput />
                  <button
                    onClick={() => handleVerifyCode(codeDigits)}
                    disabled={isLoading || codeDigits.some(d => !d)}
                    className={btnPrimary} style={btnStyle}
                  >
                    {isLoading
                      ? <span className="flex items-center justify-center gap-2"><Spinner /> Создаём аккаунт...</span>
                      : 'Подтвердить и создать аккаунт 🐾'}
                  </button>
                  <div className="text-center">
                    {countdown > 0 ? (
                      <p className="text-sm text-gray-400">Отправить повторно через {countdown}с</p>
                    ) : (
                      <button type="button" onClick={handleResend} disabled={isLoading}
                        className="text-sm font-semibold text-blue-500 hover:text-blue-700 transition">
                        Отправить код повторно
                      </button>
                    )}
                  </div>
                  <button type="button" onClick={() => { setCodeStep('email'); setCodeDigits(['','','','','','']); setError(null); setSuccess(null) }}
                    className="w-full text-sm text-gray-400 hover:text-gray-600 transition">
                    ← Изменить данные
                  </button>
                </div>
              )}

              <p className="text-center text-sm text-gray-500 pt-4">
                Уже есть аккаунт?{' '}
                <button type="button" onClick={() => switchTab('login')}
                  className="font-semibold text-blue-500 hover:text-blue-700 transition">
                  Войти
                </button>
              </p>
            </>
          )}
        </div>

        {/* ── Подвал ── */}
        <div className="bg-white px-8 pb-5 text-center">
          <p className="text-xs text-gray-400">© 2025 PetMatch · Все права защищены</p>
        </div>
      </div>
      </div>{/* конец центрирующей обёртки */}
    </div>
  )
}
