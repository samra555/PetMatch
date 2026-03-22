'use client'

import { useNotifications } from '@/lib/hooks/useNotifications'

const typeIcon: Record<string, string> = {
  match:   '💞',
  message: '💬',
  swipe:   '🔥',
  default: '🔔',
}

export default function NotificationsPage() {
  const { notifications, isLoading, unreadCount, markRead, markAllRead } = useNotifications()

  return (
    <div className="p-6 max-w-2xl mx-auto">
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold">
          Уведомления 🔔
          {unreadCount > 0 && (
            <span className="ml-2 text-sm bg-primary text-white rounded-full px-2 py-0.5">
              {unreadCount}
            </span>
          )}
        </h1>
        {unreadCount > 0 && (
          <button onClick={markAllRead}
            className="text-sm text-primary font-medium hover:underline">
            Прочитать все
          </button>
        )}
      </div>

      {isLoading ? (
        <div className="space-y-3">
          {[...Array(5)].map((_, i) => (
            <div key={i} className="h-16 bg-gray-200 rounded-2xl animate-pulse" />
          ))}
        </div>
      ) : notifications.length === 0 ? (
        <div className="text-center mt-24">
          <p className="text-5xl mb-4">🔔</p>
          <p className="text-gray-500">Уведомлений пока нет</p>
        </div>
      ) : (
        <div className="space-y-2">
          {notifications.map(n => (
            <div key={n.id}
              onClick={() => !n.is_read && markRead(n.id)}
              className={`flex items-start gap-3 bg-white rounded-2xl p-4 shadow-sm cursor-pointer transition
                ${!n.is_read ? 'border-l-4 border-primary' : 'opacity-70'}`}>
              <span className="text-2xl mt-0.5">
                {typeIcon[n.type] ?? typeIcon.default}
              </span>
              <div className="flex-1 min-w-0">
                <p className="font-medium text-sm">{n.message}</p>
                <p className="text-xs text-gray-400 mt-1">
                  {new Date(n.created_at).toLocaleString('ru', {
                    day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit',
                  })}
                </p>
              </div>
              {!n.is_read && (
                <span className="w-2 h-2 rounded-full bg-primary mt-2 shrink-0" />
              )}
            </div>
          ))}
        </div>
      )}
    </div>
  )
}
