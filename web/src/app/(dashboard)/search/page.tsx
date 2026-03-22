'use client'

import { useState, useEffect, useCallback } from 'react'
import api from '@/lib/api/generated'
import { Pet } from '@/types'
import PetCard from '@/components/pet/PetCard'

export default function SearchPage() {
  const [species, setSpecies] = useState('')
  const [breed, setBreed]     = useState('')
  const [results, setResults] = useState<Pet[]>([])
  const [isLoading, setLoading] = useState(false)
  const [searched, setSearched] = useState(false)

  const search = useCallback(async () => {
    setLoading(true)
    setSearched(true)
    const params = new URLSearchParams()
    if (species) params.set('species', species)
    if (breed)   params.set('breed', breed)
    try {
      const r = await api.get<{ data: Pet[] }>(`/search/pets?${params}`)
      setResults(r.data.data ?? [])
    } catch {
      setResults([])
    } finally {
      setLoading(false)
    }
  }, [species, breed])

  // автопоиск при смене фильтров (debounce)
  useEffect(() => {
    const timer = setTimeout(() => { search() }, 500)
    return () => clearTimeout(timer)
  }, [species, breed, search])

  return (
    <div className="p-6 max-w-4xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">Поиск 🔍</h1>

      {/* Фильтры */}
      <div className="bg-white rounded-2xl p-4 shadow-sm mb-6 flex flex-col sm:flex-row gap-3">
        <select value={species} onChange={e => setSpecies(e.target.value)}
          className="flex-1 border border-gray-200 rounded-xl px-4 py-3 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary">
          <option value="">Все виды</option>
          <option value="dog">🐕 Собака</option>
          <option value="cat">🐈 Кошка</option>
          <option value="bird">🐦 Птица</option>
          <option value="rabbit">🐇 Кролик</option>
          <option value="other">Другое</option>
        </select>
        <input placeholder="Порода..." value={breed} onChange={e => setBreed(e.target.value)}
          className="flex-1 border border-gray-200 rounded-xl px-4 py-3 bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary" />
      </div>

      {/* Результаты */}
      {isLoading ? (
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          {[...Array(6)].map((_, i) => (
            <div key={i} className="h-64 bg-gray-200 rounded-2xl animate-pulse" />
          ))}
        </div>
      ) : results.length > 0 ? (
        <>
          <p className="text-sm text-gray-500 mb-4">Найдено: {results.length}</p>
          <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
            {results.map(pet => <PetCard key={pet.id} pet={pet} />)}
          </div>
        </>
      ) : searched ? (
        <div className="text-center mt-20">
          <p className="text-5xl mb-4">🔍</p>
          <p className="text-gray-500">Питомцы не найдены</p>
          <p className="text-sm text-gray-400 mt-1">Попробуй другие фильтры</p>
        </div>
      ) : null}
    </div>
  )
}
