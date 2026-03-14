'use client'

import { useState, useEffect, useRef } from 'react'
import { useChat } from '@/lib/hooks/useChat'
import MessageBubble from './MessageBubble'

export default function ChatWindow({ conversationId }: { conversationId: string }) {
  const { messages, sendMessage, isLoading } = useChat(conversationId)
  const [text, setText] = useState('')
  const bottomRef = useRef<HTMLDivElement>(null)

  useEffect(() => {
    bottomRef.current?.scrollIntoView({ behavior: 'smooth' })
  }, [messages])

  const handleSend = async (e: React.FormEvent) => {
    e.preventDefault()
    if (!text.trim()) return
    await sendMessage(text)
    setText('')
  }

  return (
    <div className="flex flex-col h-full">
      <div className="flex-1 overflow-y-auto p-4 space-y-2">
        {isLoading ? <p className="text-center text-gray-400">Loading...</p> : (
          messages.map(msg => <MessageBubble key={msg.id} message={msg} />)
        )}
        <div ref={bottomRef} />
      </div>
      <form onSubmit={handleSend} className="p-4 border-t flex gap-2">
        <input value={text} onChange={e => setText(e.target.value)} placeholder="Type a message..."
          className="flex-1 border rounded-full px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary" />
        <button type="submit" className="bg-primary text-white px-5 py-2 rounded-full font-medium hover:bg-primary-dark transition">
          Send
        </button>
      </form>
    </div>
  )
}

