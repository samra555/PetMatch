'use client'

import { useEffect } from 'react'
import { useRouter } from 'next/navigation'

export default function HomePage() {
  const router = useRouter()

  useEffect(() => {
    const token = localStorage.getItem('access_token')
    router.replace(token ? '/discover' : '/login')
  }, [router])

  // Заглушка пока идёт редирект
  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50">
      <p className="text-gray-400 animate-pulse text-lg">🐾 Загрузка...</p>
    </div>
  )
}
