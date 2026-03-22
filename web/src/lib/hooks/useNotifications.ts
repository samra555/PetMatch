import { useState, useEffect, useCallback } from 'react'
import api from '@/lib/api/generated'
import { Notification } from '@/types'

export function useNotifications() {
  const [notifications, setNotifications] = useState<Notification[]>([])
  const [isLoading, setLoading]           = useState(true)
  const [unreadCount, setUnreadCount]     = useState(0)

  const fetchAll = useCallback(() => {
    setLoading(true)
    api.get<{ data: Notification[] }>('/notifications')
      .then(r => {
        const list = r.data.data ?? []
        setNotifications(list)
        setUnreadCount(list.filter(n => !n.is_read).length)
      })
      .finally(() => setLoading(false))
  }, [])

  useEffect(() => { fetchAll() }, [fetchAll])

  const markRead = useCallback(async (id: string) => {
    await api.patch(`/notifications/${id}/read`)
    setNotifications(prev =>
      prev.map(n => n.id === id ? { ...n, is_read: true } : n)
    )
    setUnreadCount(c => Math.max(0, c - 1))
  }, [])

  const markAllRead = useCallback(async () => {
    await api.patch('/notifications/read-all')
    setNotifications(prev => prev.map(n => ({ ...n, is_read: true })))
    setUnreadCount(0)
  }, [])

  return { notifications, isLoading, unreadCount, markRead, markAllRead }
}

