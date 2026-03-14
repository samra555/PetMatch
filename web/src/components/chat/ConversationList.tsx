'use client'

import Link from 'next/link'
import { useChat } from '@/lib/hooks/useChat'

export default function ConversationList() {
  const { conversations, isLoading } = useChat()

  if (isLoading) return <div className="space-y-3">{[...Array(5)].map((_, i) => (
    <div key={i} className="h-16 bg-gray-100 rounded-2xl animate-pulse" />
  ))}</div>

  return (
    <div className="space-y-2">
      {conversations.map(conv => (
        <Link key={conv.id} href={`/chat/${conv.id}`}
          className="flex items-center gap-4 bg-white rounded-2xl p-4 shadow-sm hover:shadow-md transition">
          <div className="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center text-xl">🐾</div>
          <div className="flex-1 min-w-0">
            <p className="font-semibold truncate">{conv.pet_name ?? 'Conversation'}</p>
            <p className="text-sm text-gray-500 truncate">{conv.last_message ?? 'No messages yet'}</p>
          </div>
        </Link>
      ))}
    </div>
  )
}

