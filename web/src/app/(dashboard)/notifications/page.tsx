'use client'

export default function NotificationsPage() {
  // TODO: fetch from API
  const notifications: any[] = []

  return (
    <div className="p-6">
      <h1 className="text-2xl font-bold mb-6">Notifications 🔔</h1>
      {notifications.length === 0
        ? <p className="text-gray-500 text-center mt-20">No notifications yet</p>
        : notifications.map(n => (
          <div key={n.id} className={`bg-white rounded-xl p-4 mb-3 shadow-sm ${!n.is_read ? 'border-l-4 border-primary' : ''}`}>
            <p className="font-medium">{n.message}</p>
            <p className="text-xs text-gray-400 mt-1">{n.created_at}</p>
          </div>
        ))
      }
    </div>
  )
}

