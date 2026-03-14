'use client'

import { usePets } from '@/lib/hooks/usePets'
import PetCard from '@/components/pet/PetCard'
import Link from 'next/link'

export default function PetsPage() {
  const { pets, isLoading } = usePets()

  return (
    <div className="p-6">
      <div className="flex justify-between items-center mb-6">
        <h1 className="text-2xl font-bold">My Pets</h1>
        <Link href="/pets/new" className="bg-primary text-white px-4 py-2 rounded-xl font-medium hover:bg-primary-dark transition">
          + Add Pet
        </Link>
      </div>
      {isLoading ? (
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          {[...Array(6)].map((_, i) => <div key={i} className="h-64 bg-gray-200 rounded-2xl animate-pulse" />)}
        </div>
      ) : (
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          {pets.map(pet => <PetCard key={pet.id} pet={pet} />)}
        </div>
      )}
    </div>
  )
}

