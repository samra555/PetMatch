'use client'

import { useEffect } from 'react'
import { useRouter } from 'next/navigation'
import Sidebar from '@/components/layout/Sidebar'
import MobileNav from '@/components/layout/MobileNav'
import api from '@/lib/api/generated'
import { useAuthStore } from '@/lib/stores/authStore'

export default function DashboardLayout({ children }: { children: React.ReactNode }) {
  const router = useRouter()
  const { user, setUser } = useAuthStore()

  useEffect(() => {
    // Если профиль не загружен (например, после перезагрузки страницы) — получаем его
    // Если сессия истекла — interceptor попробует refresh, иначе редиректнет на /login
    if (!user) {
      api.get('/users/me')
        .then(res => setUser(res.data.data))
        .catch(() => router.replace('/login'))
    }
  }, [router, setUser, user])

  return (
    <div className="flex h-screen bg-gray-50">
      <Sidebar />
      <main className="flex-1 overflow-y-auto pb-20 md:pb-0">
        {children}
      </main>
      <MobileNav />
    </div>
  )
}
