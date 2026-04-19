import { useAuthStore } from '@/lib/stores/authStore'
import api from '@/lib/api/generated'
import { useState } from 'react'

export function useAuth() {
  const { user, setUser, clearUser } = useAuthStore()
  const [isLoading, setIsLoading] = useState(false)

  const login = async (email: string, password: string) => {
    setIsLoading(true)
    try {
      // Бэк ставит httpOnly-куки (access_token, refresh_token, csrf_token)
      await api.post('/auth/login', { email, password })
      // Загружаем профиль — кука уже есть, запрос пройдёт
      const profile = await api.get('/users/me')
      setUser(profile.data.data)
    } finally {
      setIsLoading(false)
    }
  }

  const register = async (name: string, email: string, password: string, code: string) => {
    setIsLoading(true)
    try {
      await api.post('/auth/register', { name, email, password, code })
      await login(email, password)
    } finally {
      setIsLoading(false)
    }
  }

  const requestCode = async (email: string, purpose: 'login' | 'register') => {
    setIsLoading(true)
    try {
      const { data } = await api.post('/auth/request-code', { email, purpose })
      return data.data as { message: string; ttl_seconds: number }
    } finally {
      setIsLoading(false)
    }
  }

  const verifyCode = async (
    email: string,
    code: string,
    purpose: 'login' | 'register',
    name?: string,
  ) => {
    setIsLoading(true)
    try {
      // Бэк ставит httpOnly-куки
      await api.post('/auth/verify-code', {
        email,
        code,
        purpose,
        ...(name ? { name } : {}),
      })
      // Кука есть — загружаем профиль
      try {
        const profile = await api.get('/users/me')
        setUser(profile.data.data)
      } catch {
        // профиль загрузится при следующем открытии
      }
    } finally {
      setIsLoading(false)
    }
  }

  const logout = async () => {
    try {
      // Бэк очищает httpOnly-куки через Set-Cookie с истёкшим временем
      await api.post('/auth/logout', {})
    } catch {
      // best effort — даже если запрос упал, очищаем локальный стейт
    }
    clearUser()
    window.location.href = '/login'
  }

  return { user, isLoading, login, register, requestCode, verifyCode, logout }
}

