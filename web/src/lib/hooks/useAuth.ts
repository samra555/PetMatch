import { useAuthStore } from '@/lib/stores/authStore'
import api from '@/lib/api/generated'
import { useState } from 'react'

export function useAuth() {
  const { user, setUser, clearUser } = useAuthStore()
  const [isLoading, setIsLoading] = useState(false)

  const login = async (email: string, password: string) => {
    setIsLoading(true)
    try {
      const { data } = await api.post('/auth/login', { email, password })
      localStorage.setItem('access_token', data.data.access_token)
      localStorage.setItem('refresh_token', data.data.refresh_token)
      const profile = await api.get('/users/me')
      setUser(profile.data.data)
    } finally {
      setIsLoading(false)
    }
  }

  const register = async (name: string, email: string, password: string) => {
    setIsLoading(true)
    try {
      await api.post('/auth/register', { name, email, password })
      await login(email, password)
    } finally {
      setIsLoading(false)
    }
  }

  const logout = () => {
    localStorage.removeItem('access_token')
    localStorage.removeItem('refresh_token')
    clearUser()
    window.location.href = '/login'
  }

  return { user, isLoading, login, register, logout }
}

