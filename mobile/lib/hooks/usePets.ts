import { useState, useEffect } from 'react'
import api from '@/lib/api'

interface Pet {
  id: string
  name: string
  species: string
  breed: string
  gender: string
  age_months: number
  description?: string
  photo_url?: string | null
}

export function usePets(id?: string) {
  const [pets, setPets]       = useState<Pet[]>([])
  const [pet, setPet]         = useState<Pet | null>(null)
  const [isLoading, setLoading] = useState(true)
  const [error, setError]     = useState<string | null>(null)

  useEffect(() => {
    setLoading(true)
    const url = id ? `/pets/${id}` : '/pets'
    api.get(url)
      .then(r => id ? setPet(r.data.data) : setPets(r.data.data))
      .catch(() => setError('Failed to load pets'))
      .finally(() => setLoading(false))
  }, [id])

  const createPet = async (data: Omit<Pet, 'id'>) => {
    const res = await api.post('/pets', data)
    setPets(prev => [...prev, res.data.data])
    return res.data.data as Pet
  }

  const deletePet = async (petId: string) => {
    await api.delete(`/pets/${petId}`)
    setPets(prev => prev.filter(p => p.id !== petId))
  }

  return { pets, pet, isLoading, error, createPet, deletePet }
}

