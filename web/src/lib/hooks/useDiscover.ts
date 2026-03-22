import { useState, useEffect, useCallback } from 'react'
import api from '@/lib/api/generated'
import { Pet } from '@/types'

interface SwipeResult {
  matched: boolean
  match_id?: string
  conversation_id?: string
}

export function useDiscover(limit = 10) {
  const [pets, setPets]             = useState<Pet[]>([])
  const [index, setIndex]           = useState(0)
  const [isLoading, setLoading]     = useState(true)
  const [error, setError]           = useState<string | null>(null)
  const [matchResult, setMatchResult] = useState<SwipeResult | null>(null)

  const fetchQueue = useCallback(() => {
    setLoading(true)
    setError(null)
    api.get<{ data: { pets: Pet[] } }>(`/discover?limit=${limit}`)
      .then(r => { setPets(r.data.data.pets ?? []); setIndex(0) })
      .catch(() => setError('Не удалось загрузить питомцев'))
      .finally(() => setLoading(false))
  }, [limit])

  useEffect(() => { fetchQueue() }, [fetchQueue])

  // когда очередь закончилась — подгружаем следующую
  useEffect(() => {
    if (!isLoading && index >= pets.length && pets.length > 0) fetchQueue()
  }, [index, pets.length, isLoading, fetchQueue])

  const swipe = useCallback(async (liked: boolean) => {
    const pet = pets[index]
    if (!pet) return
    try {
      const res = await api.post<{ data: SwipeResult }>('/discover/swipe', {
        target_pet_id: pet.id,
        liked,
      })
      if (res.data.data?.matched) setMatchResult(res.data.data)
    } catch {
      // свайп не критичный — просто переходим дальше
    } finally {
      setIndex(i => i + 1)
    }
  }, [pets, index])

  const clearMatch = useCallback(() => setMatchResult(null), [])

  return {
    currentPet: pets[index] ?? null,
    isLoading,
    error,
    matchResult,
    swipe,
    clearMatch,
  }
}

