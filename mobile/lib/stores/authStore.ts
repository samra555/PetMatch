import { create } from 'zustand'

interface User {
  id: string
  email: string
  name: string
  avatar_url?: string
}

interface AuthState {
  user: User | null
  accessToken: string | null
  setUser: (user: User) => void
  setToken: (token: string) => void
  clear: () => void
}

export const useAuthStore = create<AuthState>(set => ({
  user: null,
  accessToken: null,
  setUser:  user  => set({ user }),
  setToken: token => set({ accessToken: token }),
  clear:    ()    => set({ user: null, accessToken: null }),
}))

