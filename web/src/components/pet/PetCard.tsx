import Image from 'next/image'
import Link from 'next/link'
import { Pet } from '@/types'

export default function PetCard({ pet }: { pet: Pet }) {
  return (
    <Link href={`/pets/${pet.id}`} className="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
      <div className="relative h-48 bg-gray-100">
        {pet.photo_url
          ? <Image src={pet.photo_url} alt={pet.name} fill className="object-cover" />
          : <div className="flex items-center justify-center h-full text-6xl">🐾</div>
        }
      </div>
      <div className="p-4">
        <h3 className="font-semibold text-lg">{pet.name}</h3>
        <p className="text-sm text-gray-500">{pet.breed} · {pet.gender}</p>
        <p className="text-xs text-gray-400 mt-1">{Math.floor(pet.age_months / 12)}y {pet.age_months % 12}m</p>
      </div>
    </Link>
  )
}

