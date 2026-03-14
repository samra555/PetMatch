'use client'

import { useState } from 'react'

export default function SearchPage() {
  const [species, setSpecies] = useState('')
  const [breed, setBreed] = useState('')

  return (
    <div className="p-6">
      <h1 className="text-2xl font-bold mb-6">Search 🔍</h1>
      <div className="bg-white rounded-2xl p-4 shadow-sm mb-6 space-y-3">
        <select value={species} onChange={e => setSpecies(e.target.value)}
          className="w-full border rounded-xl px-4 py-3">
          <option value="">All species</option>
          <option value="dog">Dog</option>
          <option value="cat">Cat</option>
          <option value="bird">Bird</option>
          <option value="rabbit">Rabbit</option>
        </select>
        <input placeholder="Breed" value={breed} onChange={e => setBreed(e.target.value)}
          className="w-full border rounded-xl px-4 py-3" />
      </div>
      <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
        {/* TODO: render search results */}
      </div>
    </div>
  )
}

