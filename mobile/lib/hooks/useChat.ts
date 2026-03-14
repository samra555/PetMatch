import { useState, useEffect } from 'react'
import api from '@/lib/api'

interface Message {
  id: string
  conversation_id: string
  sender_id: string
  content: string
  is_read: boolean
  is_own: boolean
  sent_at: string
}

interface Conversation {
  id: string
  match_id: string
  pet_name?: string
  last_message?: string
}

export function useChat(conversationId?: string) {
  const [conversations, setConversations] = useState<Conversation[]>([])
  const [messages, setMessages]           = useState<Message[]>([])
  const [isLoading, setLoading]           = useState(true)

  useEffect(() => {
    setLoading(true)
    if (conversationId) {
      api.get(`/conversations/${conversationId}/messages`)
        .then(r => setMessages(r.data.data))
        .finally(() => setLoading(false))
    } else {
      api.get('/conversations')
        .then(r => setConversations(r.data.data))
        .finally(() => setLoading(false))
    }
  }, [conversationId])

  const sendMessage = async (content: string) => {
    if (!conversationId) return
    const res = await api.post(`/conversations/${conversationId}/messages`, { content })
    setMessages(prev => [res.data.data, ...prev])
  }

  const markRead = async () => {
    if (!conversationId) return
    await api.post(`/conversations/${conversationId}/read`)
  }

  return { conversations, messages, isLoading, sendMessage, markRead }
}

