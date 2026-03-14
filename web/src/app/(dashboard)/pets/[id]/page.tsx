'use client'

import { usePets } from '@/lib/hooks/usePets'
import PetGallery from '@/components/pet/PetGallery'
import Link from 'next/link'

export default function PetDetailPage({ params }: { params: { id: string } }) {
  const { pet, isLoading } = usePets(params.id)

  if (isLoading) return <div className="p-6">Loading...</div>
  if (!pet) return <div className="p-6">Pet not found</div>

  return (
    <div className="p-6 max-w-2xl mx-auto">
      <div className="flex justify-between mb-4">
        <h1 className="text-2xl font-bold">{pet.name}</h1>
        <Link href={`/pets/${params.id}/edit`} className="text-primary font-medium">Edit</Link>
      </div>
      <PetGallery petId={params.id} />
      <div className="mt-4 space-y-2 text-gray-600">
        <p><span className="font-medium">Species:</span> {pet.species}</p>
        <p><span className="font-medium">Breed:</span> {pet.breed}</p>
        <p><span className="font-medium">Gender:</span> {pet.gender}</p>
        <p><span className="font-medium">Age:</span> {Math.floor(pet.age_months / 12)}y {pet.age_months % 12}m</p>
        {pet.description && <p className="mt-4">{pet.description}</p>}
      </div>
    </div>
  )
}

