'use client'

import ConversationList from '@/components/chat/ConversationList'

export default function ChatPage() {
  return (
    <div className="p-6">
      <h1 className="text-2xl font-bold mb-6">Messages 💬</h1>
      <ConversationList />
    </div>
  )
}

