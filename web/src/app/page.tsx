'use client'

import { useEffect } from 'react'
import { useRouter } from 'next/navigation'
import api from '@/lib/api/generated'
import { useAuthStore } from '@/lib/stores/authStore'

export default function HomePage() {
  const router = useRouter()
  const { setUser } = useAuthStore()

  useEffect(() => {
    // Проверяем активную сессию через API (access_token в httpOnly-куке)
    api.get('/users/me')
      .then(res => {
        setUser(res.data.data)
        router.replace('/discover')
      })
      .catch(() => router.replace('/login'))
  }, [router, setUser])

  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50">
      <p className="text-gray-400 animate-pulse text-lg">🐾 Загрузка...</p>
    </div>
  )
}
