import { create } from 'zustand'

interface UiState {
  isLoading: boolean
  toast: string | null
  setLoading: (v: boolean) => void
  showToast: (message: string) => void
  hideToast: () => void
}

export const useUiStore = create<UiState>(set => ({
  isLoading: false,
  toast: null,
  setLoading: v       => set({ isLoading: v }),
  showToast:  message => set({ toast: message }),
  hideToast:  ()      => set({ toast: null }),
}))

