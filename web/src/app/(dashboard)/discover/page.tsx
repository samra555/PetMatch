'use client'

import SwipeCard from '@/components/pet/SwipeCard'
import { useState } from 'react'

export default function DiscoverPage() {
  const [currentIndex, setCurrentIndex] = useState(0)

  // TODO: fetch discover queue from API
  const pets: any[] = []

  if (pets.length === 0) {
    return (
      <div className="flex flex-col items-center justify-center h-full text-center p-6">
        <p className="text-6xl mb-4">🐾</p>
        <h2 className="text-xl font-bold mb-2">No more pets nearby</h2>
        <p className="text-gray-500">Check back later for new matches!</p>
      </div>
    )
  }

  return (
    <div className="flex flex-col items-center justify-center h-full p-6">
      <h1 className="text-2xl font-bold mb-6">Discover</h1>
      <SwipeCard pet={pets[currentIndex]} onSwipe={() => setCurrentIndex(i => i + 1)} />
    </div>
  )
}

