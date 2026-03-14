// ─── Shared ────────────────────────────────────────────────────────────────

export interface ApiResponse<T> {
  data: T
  meta?: PaginationMeta
}

export interface PaginationMeta {
  page: number
  per_page: number
  total: number
  total_pages: number
}

// ─── User ───────────────────────────────────────────────────────────────────

export interface User {
  id: string
  email: string
  name: string
  avatar_url?: string
  created_at: string
}

// ─── Auth ───────────────────────────────────────────────────────────────────

export interface LoginRequest {
  email: string
  password: string
}

export interface RegisterRequest {
  email: string
  password: string
  name: string
}

export interface AuthTokens {
  access_token: string
  refresh_token: string
  expires_in: number
}

// ─── Pet ────────────────────────────────────────────────────────────────────

export type PetSpecies = 'dog' | 'cat' | 'bird' | 'rabbit' | 'other'
export type PetGender  = 'male' | 'female'

export interface Pet {
  id: string
  owner_id: string
  name: string
  species: PetSpecies
  breed: string
  gender: PetGender
  age_months: number
  description?: string
  photo_url?: string
  location_lat?: number
  location_lng?: number
  created_at: string
}

export interface PetPhoto {
  id: string
  pet_id: string
  url: string
  is_primary: boolean
  created_at: string
}

export interface CreatePetRequest {
  name: string
  species: PetSpecies
  breed: string
  gender: PetGender
  age_months: number
  description?: string
}

// ─── Matching ───────────────────────────────────────────────────────────────

export interface SwipeRequest {
  pet_id: string
  target_pet_id: string
  liked: boolean
}

export interface SwipeResponse {
  matched: boolean
  match_id?: string
  conversation_id?: string
}

export interface Match {
  id: string
  pet_id_1: string
  pet_id_2: string
  pet_name?: string
  conversation_id?: string
  matched_at: string
}

// ─── Chat ───────────────────────────────────────────────────────────────────

export interface Conversation {
  id: string
  match_id: string
  pet_name?: string
  last_message?: string
  unread_count: number
  updated_at: string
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

export interface SendMessageRequest {
  content: string
}

// ─── Notification ───────────────────────────────────────────────────────────

export type NotificationType = 'match' | 'message' | 'system'

export interface Notification {
  id: string
  type: NotificationType
  message: string
  payload: Record<string, unknown>
  is_read: boolean
  created_at: string
}

// ─── Search ─────────────────────────────────────────────────────────────────

export interface SearchPetsRequest {
  q?: string
  species?: PetSpecies
  breed?: string
  gender?: PetGender
  age_min?: number
  age_max?: number
  page?: number
  per_page?: number
}

export interface SearchNearbyRequest {
  lat: number
  lng: number
  radius_km?: number
  species?: PetSpecies
}

// ─── Moderation ─────────────────────────────────────────────────────────────

export type ReportReason = 'spam' | 'abuse' | 'fake' | 'other'
export type ReportStatus = 'pending' | 'resolved' | 'dismissed'

export interface Report {
  id: string
  reporter_id: string
  target_type: 'user' | 'pet' | 'message'
  target_id: string
  reason: ReportReason
  comment?: string
  status: ReportStatus
  created_at: string
}

export interface CreateReportRequest {
  target_type: 'user' | 'pet' | 'message'
  target_id: string
  reason: ReportReason
  comment?: string
}

