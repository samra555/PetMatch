export interface User {
  id: string
  email: string
  name: string
  avatar_url?: string
  created_at: string
}

export interface Pet {
  id: string
  owner_id: string
  name: string
  species: 'dog' | 'cat' | 'bird' | 'rabbit' | 'other'
  breed: string
  gender: 'male' | 'female'
  age_months: number
  description?: string
  photo_url?: string
  created_at: string
}

export interface Match {
  id: string
  pet_id_1: string
  pet_id_2: string
  pet_name?: string
  conversation_id?: string
  matched_at: string
}

export interface Message {
  id: string
  conversation_id: string
  sender_id: string
  content: string
  is_read: boolean
  is_own: boolean
  sent_at: string
}

export interface Conversation {
  id: string
  match_id: string
  pet_name?: string
  last_message?: string
}

export interface Notification {
  id: string
  type: string
  message: string
  payload: Record<string, unknown>
  is_read: boolean
  created_at: string
}

