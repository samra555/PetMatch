'use client'

import { useAuth } from '@/lib/hooks/useAuth'

export default function ProfilePage() {
  const { user, logout } = useAuth()

  return (
    <div className="p-6 max-w-md mx-auto">
      <h1 className="text-2xl font-bold mb-6">Profile 👤</h1>
      {user && (
        <div className="bg-white rounded-2xl p-6 shadow-sm space-y-4">
          <div className="w-20 h-20 rounded-full bg-primary/20 flex items-center justify-center text-4xl mx-auto">
            {user.name[0]}
          </div>
          <p className="text-xl font-semibold text-center">{user.name}</p>
          <p className="text-gray-500 text-center">{user.email}</p>
          <button onClick={logout}
            className="w-full mt-6 border border-red-400 text-red-400 py-3 rounded-xl font-medium hover:bg-red-50 transition">
            Sign Out
          </button>
        </div>
      )}
    </div>
  )
}

