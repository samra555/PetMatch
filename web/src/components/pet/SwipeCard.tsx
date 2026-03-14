'use client'

import Image from 'next/image'
import { Pet } from '@/types'

interface SwipeCardProps {
  pet: Pet
  onSwipe: (liked: boolean) => void
}

export default function SwipeCard({ pet, onSwipe }: SwipeCardProps) {
  return (
    <div className="relative w-80 h-96 bg-white rounded-3xl shadow-xl overflow-hidden">
      <div className="relative h-3/4 bg-gray-100">
        {pet.photo_url
          ? <Image src={pet.photo_url} alt={pet.name} fill className="object-cover" />
          : <div className="flex items-center justify-center h-full text-8xl">🐾</div>
        }
      </div>
      <div className="p-4">
        <h2 className="text-xl font-bold">{pet.name}</h2>
        <p className="text-gray-500">{pet.breed} · {pet.species}</p>
      </div>
      <div className="absolute bottom-4 left-0 right-0 flex justify-center gap-8">
        <button onClick={() => onSwipe(false)}
          className="w-14 h-14 bg-white rounded-full shadow-md flex items-center justify-center text-2xl hover:scale-110 transition">
          ❌
        </button>
        <button onClick={() => onSwipe(true)}
          className="w-14 h-14 bg-white rounded-full shadow-md flex items-center justify-center text-2xl hover:scale-110 transition">
          💚
        </button>
      </div>
    </div>
  )
}

