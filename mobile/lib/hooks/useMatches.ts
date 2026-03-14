import { useState, useEffect } from 'react'
import api from '@/lib/api'

interface Match {
  id: string
  pet_id_1: string
  pet_id_2: string
  pet_name?: string
  conversation_id?: string
  matched_at: string
}

export function useMatches() {
  const [matches, setMatches]   = useState<Match[]>([])
  const [isLoading, setLoading] = useState(true)

  const fetch = () => {
    setLoading(true)
    api.get('/matches')
      .then(r => setMatches(r.data.data))
      .finally(() => setLoading(false))
  }

  useEffect(() => { fetch() }, [])

  const swipe = async (petId: string, targetPetId: string, liked: boolean) => {
    const res = await api.post('/discover/swipe', { pet_id: petId, target_pet_id: targetPetId, liked })
    if (res.data.data?.matched) fetch()
    return res.data.data
  }

  return { matches, isLoading, swipe, refetch: fetch }
}

