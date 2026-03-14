import { useState, useEffect } from 'react'
import api from '@/lib/api/generated'
import { Pet } from '@/types'

export function usePets(id?: string) {
  const [pets, setPets] = useState<Pet[]>([])
  const [pet, setPet] = useState<Pet | null>(null)
  const [isLoading, setIsLoading] = useState(true)

  useEffect(() => {
    if (id) {
      api.get(`/pets/${id}`).then(r => setPet(r.data.data)).finally(() => setIsLoading(false))
    } else {
      api.get('/pets').then(r => setPets(r.data.data)).finally(() => setIsLoading(false))
    }
  }, [id])

  return { pets, pet, isLoading }
}

