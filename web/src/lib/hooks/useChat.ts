import { useState, useEffect } from 'react'
import api from '@/lib/api/generated'
import { Message } from '@/types'

export function useChat(conversationId?: string) {
  const [conversations, setConversations] = useState<any[]>([])
  const [messages, setMessages] = useState<Message[]>([])
  const [isLoading, setIsLoading] = useState(true)

  useEffect(() => {
    if (conversationId) {
      api.get(`/conversations/${conversationId}/messages`)
        .then(r => setMessages(r.data.data))
        .finally(() => setIsLoading(false))
    } else {
      api.get('/conversations')
        .then(r => setConversations(r.data.data))
        .finally(() => setIsLoading(false))
    }
  }, [conversationId])

  const sendMessage = async (content: string) => {
    const { data } = await api.post(`/conversations/${conversationId}/messages`, { content })
    setMessages(prev => [...prev, { ...data.data, is_own: true }])
  }

  return { conversations, messages, sendMessage, isLoading }
}

