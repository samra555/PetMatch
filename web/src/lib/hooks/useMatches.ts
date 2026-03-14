import { useState, useEffect } from 'react'
import api from '@/lib/api/generated'

export function useMatches() {
  const [matches, setMatches] = useState<any[]>([])
  const [isLoading, setIsLoading] = useState(true)

  useEffect(() => {
    api.get('/matches').then(r => setMatches(r.data.data)).finally(() => setIsLoading(false))
  }, [])

  return { matches, isLoading }
}

