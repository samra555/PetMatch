import { useState, useEffect } from 'react'
import AsyncStorage from '@react-native-async-storage/async-storage'
import api from '@/lib/api'

export function useAuth() {
  const [isLoggedIn, setIsLoggedIn] = useState<boolean | null>(null)

  useEffect(() => {
    AsyncStorage.getItem('access_token').then(token => setIsLoggedIn(!!token))
  }, [])

  const login = async (email: string, password: string) => {
    const res = await api.post('/auth/login', { email, password })
    const { access_token } = res.data.data
    await AsyncStorage.setItem('access_token', access_token)
    setIsLoggedIn(true)
    return res.data.data
  }

  const register = async (email: string, password: string, name: string) => {
    const res = await api.post('/auth/register', { email, password, name })
    const { access_token } = res.data.data
    await AsyncStorage.setItem('access_token', access_token)
    setIsLoggedIn(true)
    return res.data.data
  }

  const logout = async () => {
    await AsyncStorage.removeItem('access_token')
    setIsLoggedIn(false)
  }

  return { isLoggedIn, login, register, logout }
}

